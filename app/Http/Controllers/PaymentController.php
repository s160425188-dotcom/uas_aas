<?php

namespace App\Http\Controllers;

use App\Helpers\SecureUpload;
use App\Http\Requests\PaymentRequest;
use App\Models\{AuditLog, Payment, Purchase, PurchaseOrder, Sale};
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /** Whitelist tipe tagihan. Client tidak pernah bisa mengirim nama class sembarang. */
    private const TYPES = ['sales' => Sale::class, 'po' => PurchaseOrder::class, 'purchases' => Purchase::class];

    public function store(PaymentRequest $request, string $type, int $id)
    {
        $class   = self::TYPES[$type] ?? abort(404);
        $payable = $class::findOrFail($id);
        $this->authorize('create', [Payment::class, $payable]);   // [A01] milik sendiri / staf

        $data    = $request->validated();
        $isStaff = ! $request->user()->isCustomer();

        DB::transaction(function () use ($class, $id, $data, $isStaff, $request) {
            $payable   = $class::whereKey($id)->lockForUpdate()->firstOrFail();
            $remaining = round((float) $payable->total - $payable->committedAmount(), 2);

            if ((float) $data['amount'] > $remaining + 0.001) {
                throw ValidationException::withMessages([
                    'amount' => 'Jumlah melebihi sisa tagihan (Rp ' . number_format(max($remaining, 0), 0, ',', '.') . ').',
                ]);
            }

            $proof = null;
            if ($request->hasFile('proof')) {
                // Bukti bayar disimpan di disk PRIVAT ('local'), tidak bisa diakses langsung lewat URL
                $proof = SecureUpload::storeImage($request->file('proof'), 'payment-proofs', 'local');
            } elseif (! $isStaff) {
                throw ValidationException::withMessages(['proof' => 'Bukti pembayaran wajib diunggah.']);
            }

            $payable->payments()->create([
                'paid_by'      => auth()->id(),
                'amount'       => $data['amount'],
                'method'       => $data['method'],
                'reference_no' => $data['reference_no'] ?? null,
                'proof_file'   => $proof,
                // Pembayaran staf langsung lunas; pembayaran customer menunggu verifikasi
                'status'       => $isStaff ? 'lunas' : 'pending',
                'verified_by'  => $isStaff ? auth()->id() : null,
                'paid_at'      => $isStaff ? now() : null,
            ]);

            $payable->refreshPaymentStatus();
        });

        AuditLog::record('payment_created', auth()->id(), ['type' => $type, 'id' => $id]);
        return back()->with('success', $isStaff ? 'Pembayaran dicatat.' : 'Bukti terkirim, menunggu verifikasi.');
    }

    public function verify(Payment $payment)
    {
        return $this->decide($payment, 'lunas', 'Pembayaran diverifikasi.');
    }

    public function reject(Payment $payment)
    {
        return $this->decide($payment, 'belum_lunas', 'Pembayaran ditolak.');
    }

    private function decide(Payment $payment, string $status, string $message)
    {
        $this->authorize('verify', $payment);
        abort_unless($payment->status === 'pending', 422, 'Pembayaran sudah diproses.');

        DB::transaction(function () use ($payment, $status) {
            $payment->update([
                'status' => $status, 'verified_by' => auth()->id(),
                'paid_at' => $status === 'lunas' ? now() : null,
            ]);
            $payment->payable()->lockForUpdate()->first()->refreshPaymentStatus();
        });

        AuditLog::record('payment_' . $status, auth()->id(), ['payment' => $payment->id]);
        return back()->with('success', $message);
    }

    /** Sajikan bukti bayar lewat controller agar tiap akses diotorisasi (bukan URL publik). */
    public function proof(Payment $payment)
    {
        $this->authorize('view', $payment);
        abort_unless($payment->proof_file && Storage::disk('local')->exists($payment->proof_file), 404);
        return Storage::disk('local')->response($payment->proof_file);
    }
}