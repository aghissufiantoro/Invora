<?php

namespace App\Observers;

use App\Models\Retur;
use App\Services\StockMovementService;
use Illuminate\Support\Facades\Log;

class ReturObserver
{
    protected $stockService;

    public function __construct(StockMovementService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Ketika retur disetujui, tambah stok otomatis
     */
    public function updated(Retur $retur)
    {
        // Hanya jalankan jika status berubah jadi 'disetujui'
        if ($retur->isDirty('status') && $retur->status === 'disetujui') {
            try {
                $this->stockService->recordMovement([
                    'product_id' => $retur->product_id,
                    'transaction_type' => 'return_from_customer',
                    'quantity' => $retur->jumlah,
                    'reference_no' => 'RETUR-' . $retur->id,
                    'notes' => "Retur: {$retur->alasan}",
                    'user_id' => $retur->user_id,
                    'transaction_date' => now()
                ]);
            } catch (\Exception $e) {
                Log::error('Error recording stock movement for Retur: ' . $e->getMessage());
            }
        }
    }
}