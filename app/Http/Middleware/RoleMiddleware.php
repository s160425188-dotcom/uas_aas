<?php
namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * [OWASP A01: Broken Access Control]
 * Pemakaian di route:  ->middleware('role:admin,pegawai')
 * Prinsip "deny by default": jika user belum login / role tidak ada di daftar -> ditolak.
 * Role dibaca dari DATABASE (auth()->user()), bukan dari input request/cookie/hidden field,
 * sehingga user tidak bisa menaikkan role dengan memanipulasi request.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            // Catat percobaan akses terlarang (A09: logging & monitoring)
            AuditLog::record('access_denied', $user?->id, [
                'path'  => $request->path(),
                'roles' => $roles,
            ]);

            // 403 generik, tanpa membocorkan informasi apakah resource ada atau tidak
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request);
    }
}