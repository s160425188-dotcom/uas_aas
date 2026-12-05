<?php
namespace App\Helpers;

use App\Models\AuditLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * [OWASP A04/A08: Insecure Design, Software & Data Integrity, Unrestricted File Upload]
 *
 * Lapisan pertahanan:
 *  1. File harus benar-benar ter-upload lewat HTTP POST (isValid).
 *  2. Ukuran maksimal.
 *  3. Whitelist ekstensi (dari nama file klien).
 *  4. Validasi MIME type ASLI dari isi file (finfo / magic bytes), bukan header Content-Type klien.
 *  5. getimagesize() memastikan file memang gambar yang valid + batas dimensi.
 *  6. Re-encode gambar dengan GD -> membuang metadata (EXIF), payload tersembunyi, dan polyglot file.
 *  7. Nama file diganti UUID acak + ekstensi dari MIME terdeteksi (bukan dari input user).
 *  8. Disimpan di disk 'public' pada folder khusus (bukan folder eksekusi PHP).
 */
class SecureUpload
{
    /** Map MIME -> ekstensi final. Ekstensi ditentukan SERVER, bukan user. */
    private const MIME_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * @param  string  $directory  mis. 'products', 'avatars', 'payment-proofs'
     * @return string  path relatif yang disimpan di DB, mis. products/9b1d...f3.jpg
     */
    public static function storeImage(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $cfg = config('security.upload');

        // 1. Upload valid
        if (! $file->isValid()) {
            self::reject($file, 'upload tidak valid');
        }

        // 2. Ukuran
        if ($file->getSize() > $cfg['max_kb'] * 1024) {
            self::reject($file, 'ukuran melebihi batas', "Ukuran file maksimal {$cfg['max_kb']} KB.");
        }

        // 3. Ekstensi dari nama asli (whitelist). Hanya salah satu lapisan, belum cukup.
        $clientExt = strtolower($file->getClientOriginalExtension());
        if (! in_array($clientExt, $cfg['extensions'], true)) {
            self::reject($file, 'ekstensi ditolak', 'Format file harus jpg, jpeg, png, atau webp.');
        }

        // 4. MIME asli dari isi file (magic bytes)
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file->getRealPath());
        if (! in_array($mime, $cfg['mimes'], true)) {
            self::reject($file, "MIME ditolak: {$mime}", 'Isi file bukan gambar yang diizinkan.');
        }

        // 5. Pastikan benar-benar gambar valid + batas dimensi
        $info = @getimagesize($file->getRealPath());
        if ($info === false || $info[0] > $cfg['max_pixels'] || $info[1] > $cfg['max_pixels']) {
            self::reject($file, 'bukan gambar valid / dimensi berlebih', 'File gambar tidak valid.');
        }

        // 6. Re-encode: membuang semua data non-gambar (EXIF, komentar, payload PHP tersembunyi)
        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
            'image/png'  => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => @imagecreatefromwebp($file->getRealPath()),
        };
        if (! $image) {
            self::reject($file, 'gagal decode gambar', 'File gambar rusak atau tidak valid.');
        }

        // 7. Nama acak (UUID) + ekstensi dari MIME hasil deteksi server
        $ext      = self::MIME_EXT[$mime];
        $filename = Str::uuid()->toString() . '.' . $ext;
        $path     = trim($directory, '/') . '/' . $filename;

        ob_start();
        match ($mime) {
            'image/jpeg' => imagejpeg($image, null, 85),
            'image/png'  => (function () use ($image) { imagesavealpha($image, true); imagepng($image, null, 6); })(),
            'image/webp' => imagewebp($image, null, 85),
        };
        $binary = ob_get_clean();
        imagedestroy($image);

        // 8. Simpan lewat Storage (path dikontrol server -> tidak ada path traversal)
        Storage::disk($disk)->put($path, $binary, 'public');

        return $path;
    }

    /** Hapus file lama (mis. saat ganti foto) dengan validasi agar path tidak keluar dari folder yang diizinkan. */
    public static function delete(?string $path, string $disk = 'public'): void
    {
        if (! $path || str_contains($path, '..')) {
            return; // tolak path traversal
        }
        Storage::disk($disk)->delete($path);
    }

    private static function reject(UploadedFile $file, string $logReason, ?string $userMessage = null): never
    {
        AuditLog::record('upload_rejected', auth()->id(), [
            'reason'        => $logReason,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 100),
        ]);

        throw ValidationException::withMessages([
            'file' => $userMessage ?? 'File ditolak.',
        ]);
    }
}