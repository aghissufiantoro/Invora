<?php

// ============================================================
// app/Services/PaymentService.php
// Integrasi Midtrans Snap (GRATIS untuk sandbox, produksi butuh daftar)
// Daftar gratis di: https://dashboard.midtrans.com/register
// ============================================================
namespace App\Services;

use App\Models\Pesanan;
use App\Models\PaymentLog;

class PaymentService
{
    public function __construct()
    {
        // Set konfigurasi Midtrans dari .env
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production', false);
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;
    }

    /**
     * Buat transaksi pembayaran Midtrans Snap
     * Return: ['payment_url' => '...', 'token' => '...']
     */
    public function createPayment(Pesanan $pesanan): array
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $pesanan->kode_pesanan,
                'gross_amount' => (int) $pesanan->total,
            ],
            'customer_details' => [
                'first_name' => $pesanan->user->name,
                'email'      => $pesanan->user->email,
                'phone'      => $pesanan->user->phone ?? '-',
            ],
            'item_details' => $this->buildItemDetails($pesanan),
            'callbacks' => [
                'finish'  => route('payment.success', $pesanan->id),
                'error'   => route('payment.failed', $pesanan->id),
                'pending' => route('payment.pending', $pesanan->id),
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        $paymentUrl = config('midtrans.is_production')
            ? "https://app.midtrans.com/snap/v2/vtweb/{$snapToken}"
            : "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapToken}";

        // Simpan token ke pesanan
        $pesanan->update([
            'payment_token' => $snapToken,
            'payment_url'   => $paymentUrl,
        ]);

        return ['payment_url' => $paymentUrl, 'token' => $snapToken];
    }

    private function buildItemDetails(Pesanan $pesanan): array
    {
        $items = $pesanan->detail->map(fn($d) => [
            'id'       => $d->product_id,
            'price'    => (int) $d->harga_satuan,
            'quantity' => $d->jumlah,
            'name'     => substr($d->nama_produk, 0, 50),
        ])->toArray();

        // Tambah ongkos kirim jika ada
        if ($pesanan->ongkos_kirim > 0) {
            $items[] = [
                'id'       => 'ongkir',
                'price'    => (int) $pesanan->ongkos_kirim,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim',
            ];
        }

        return $items;
    }

    /**
     * Verifikasi notifikasi callback dari Midtrans (webhook)
     */
    public function verifyCallback(array $payload): bool
    {
        $serverKey      = config('midtrans.server_key');
        $orderId        = $payload['order_id'];
        $statusCode     = $payload['status_code'];
        $grossAmount    = $payload['gross_amount'];
        $signatureKey   = $payload['signature_key'];

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        return hash_equals($expectedSignature, $signatureKey);
    }
}