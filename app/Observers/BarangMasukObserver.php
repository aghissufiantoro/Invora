<?php

namespace App\Observers;

use App\Models\BarangMasuk;
use App\Services\StockMovementService;
use Illuminate\Support\Facades\Log;

class BarangMasukObserver
{
    protected $stockService;

    public function __construct(StockMovementService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Ketika barang masuk diverifikasi (status jadi 'verified')
     */
    public function updated(BarangMasuk $barangMasuk)
    {
        // Hanya jalankan jika status berubah jadi 'verified'
        if ($barangMasuk->isDirty('status') && $barangMasuk->status === 'verified') {
            try {
                $this->stockService->recordMovement([
                    'product_id' => $barangMasuk->product_id,
                    'transaction_type' => 'purchase',
                    'quantity' => $barangMasuk->jumlah,
                    'reference_no' => 'BM-' . $barangMasuk->id,
                    'price' => $barangMasuk->harga_beli,
                    'notes' => $barangMasuk->keterangan ?? 'Barang masuk verified',
                    'user_id' => $barangMasuk->user_id,
                    'transaction_date' => $barangMasuk->updated_at ?? now()
                ]);
            } catch (\Exception $e) {
                Log::error('Error recording stock movement for BarangMasuk: ' . $e->getMessage());
            }
        }
    }

    /**
     * Ketika barang masuk langsung dibuat dengan status verified (by owner)
     */
    public function created(BarangMasuk $barangMasuk)
    {
        // Hanya jalankan jika langsung verified (biasanya owner yang input)
        if ($barangMasuk->status === 'verified') {
            try {
                $this->stockService->recordMovement([
                    'product_id' => $barangMasuk->product_id,
                    'transaction_type' => 'purchase',
                    'quantity' => $barangMasuk->jumlah,
                    'reference_no' => 'BM-' . $barangMasuk->id,
                    'price' => $barangMasuk->harga_beli,
                    'notes' => $barangMasuk->keterangan ?? 'Barang masuk',
                    'user_id' => $barangMasuk->user_id,
                    'transaction_date' => $barangMasuk->created_at ?? now()
                ]);
            } catch (\Exception $e) {
                Log::error('Error recording stock movement for new BarangMasuk: ' . $e->getMessage());
            }
        }
    }

    /**
     * Ketika barang masuk dihapus
     */
    public function deleted(BarangMasuk $barangMasuk)
    {
        // Jika yang dihapus sudah verified, catat sebagai adjustment minus
        if ($barangMasuk->status === 'verified') {
            try {
                $this->stockService->recordMovement([
                    'product_id' => $barangMasuk->product_id,
                    'transaction_type' => 'adjustment_minus',
                    'quantity' => $barangMasuk->jumlah,
                    'reference_no' => 'DEL-BM-' . $barangMasuk->id,
                    'notes' => 'Pembatalan barang masuk (dihapus)',
                    'user_id' => auth()->id(),
                    'transaction_date' => now()
                ]);
            } catch (\Exception $e) {
                Log::error('Error recording stock movement for deleted BarangMasuk: ' . $e->getMessage());
            }
        }
    }
}