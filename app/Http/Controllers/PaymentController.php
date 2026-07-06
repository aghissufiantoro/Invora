<?php
// ============================================================
// app/Http/Controllers/PaymentController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PaymentLog;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    // Redirect setelah bayar sukses
    public function success(Pesanan $pesanan)
    {
        return redirect()->route('pembeli.pesanan.show', $pesanan)
            ->with('success', "Pembayaran berhasil! Pesanan {$pesanan->kode_pesanan} sedang diproses.");
    }

    // Redirect setelah bayar gagal
    public function failed(Pesanan $pesanan)
    {
        return redirect()->route('pembeli.pesanan.show', $pesanan)
            ->with('error', 'Pembayaran gagal. Silakan coba lagi.');
    }

    // Redirect saat pembayaran pending
    public function pending(Pesanan $pesanan)
    {
        return redirect()->route('pembeli.pesanan.show', $pesanan)
            ->with('info', 'Pembayaran sedang diproses. Kami akan konfirmasi segera.');
    }

    /**
     * Webhook/Callback dari Midtrans (server-to-server)
     * URL ini harus didaftarkan di dashboard Midtrans
     */
    public function midtransCallback(Request $request)
    {
        $payload = $request->all();

        // Verifikasi signature
        if (!$this->paymentService->verifyCallback($payload)) {
            Log::warning('Midtrans callback signature invalid', $payload);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pesanan = Pesanan::where('kode_pesanan', $payload['order_id'])->first();
        if (!$pesanan) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Simpan log
        PaymentLog::create([
            'pesanan_id' => $pesanan->id,
            'gateway' => 'midtrans',
            'transaction_id' => $payload['transaction_id'] ?? null,
            'order_id' => $payload['order_id'],
            'status' => $payload['transaction_status'],
            'gross_amount' => $payload['gross_amount'] ?? null,
            'payment_type' => $payload['payment_type'] ?? null,
            'raw_response' => $payload,
        ]);

        // Update status pesanan berdasarkan status dari Midtrans
        $transactionStatus = $payload['transaction_status'];
        $fraudStatus = $payload['fraud_status'] ?? null;

        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
            $this->konfirmasiPembayaran($pesanan, $payload);
        } elseif ($transactionStatus === 'settlement') {
            $this->konfirmasiPembayaran($pesanan, $payload);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $pesanan->update(['status_bayar' => 'gagal']);
        } elseif ($transactionStatus === 'pending') {
            // Tidak ada perubahan, masih menunggu
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * Webhook dari Xendit (alternatif gratis)
     * Daftar di: https://dashboard.xendit.co/register
     */
    public function xenditCallback(Request $request)
    {
        // Verifikasi token Xendit dari header
        $xenditCallbackToken = config('xendit.webhook_token');
        if ($request->header('x-callback-token') !== $xenditCallbackToken) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $payload = $request->all();
        $pesanan = Pesanan::where('kode_pesanan', $payload['external_id'])->first();

        if (!$pesanan) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        PaymentLog::create([
            'pesanan_id' => $pesanan->id,
            'gateway' => 'xendit',
            'transaction_id' => $payload['id'] ?? null,
            'order_id' => $payload['external_id'],
            'status' => $payload['status'],
            'gross_amount' => $payload['amount'] ?? null,
            'payment_type' => $payload['payment_method'] ?? null,
            'raw_response' => $payload,
        ]);

        if (($payload['status'] ?? '') === 'PAID') {
            $this->konfirmasiPembayaran($pesanan, $payload);
        }

        return response()->json(['message' => 'OK']);
    }
    public function manualPay(Pesanan $pesanan)
    {
        // Hindari bayar dua kali
        if ($pesanan->status_bayar === 'sudah_bayar') {
            return back()->with('info', 'Pesanan sudah dibayar.');
        }

        // Update status pembayaran
        $pesanan->update([
            'status_bayar' => 'sudah_bayar',
            'dibayar_pada' => now(),
            'payment_ref' => 'MANUAL-' . time(),
            'status' => 'dibayar',
        ]);

        // Simpan riwayat status
        $pesanan->riwayatStatus()->create([
            'diubah_oleh' => auth()->id(),
            'status_lama' => 'menunggu_pembayaran',
            'status_baru' => 'dibayar',
            'keterangan' => 'Pembayaran manual (development mode)',
        ]);

        // Notifikasi admin
        $admins = \App\Models\User::whereIn('role', ['owner', 'karyawan'])->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new \App\Notifications\PesananBaruNotification($pesanan)
            );
        }

        return redirect()
            ->route('pembeli.pesanan.show', $pesanan)
            ->with('success', 'Pembayaran berhasil!');
    }
    private function konfirmasiPembayaran(Pesanan $pesanan, array $payload): void
    {
        if ($pesanan->status_bayar === 'sudah_bayar')
            return; // hindari duplikat

        $pesanan->update([
            'status_bayar' => 'sudah_bayar',
            'dibayar_pada' => now(),
            'payment_ref' => $payload['transaction_id'] ?? $payload['id'] ?? null,
            'status' => 'dibayar',
        ]);

        $pesanan->riwayatStatus()->create([
            'diubah_oleh' => null, // sistem
            'status_lama' => 'menunggu_pembayaran',
            'status_baru' => 'dibayar',
            'keterangan' => 'Pembayaran dikonfirmasi otomatis oleh payment gateway',
        ]);

        // Kirim notifikasi ke owner/kasir bahwa pembayaran berhasil
        $admins = \App\Models\User::whereIn('role', ['owner', 'karyawan'])->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\PesananBaruNotification($pesanan));
        }
    }
}