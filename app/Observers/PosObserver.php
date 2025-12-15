<?php

namespace App\Observers;

use App\Models\Pos;
use App\Services\StockMovementService;
use Illuminate\Support\Facades\Log;

class PosObserver
{
    protected $stockService;

    public function __construct(StockMovementService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Setelah POS dibuat, catat stock movement otomatis
     */
    public function created(Pos $pos)
    {
        try {
            // Pastikan relasi detail dimuat
            $pos->loadMissing('details');

            foreach ($pos->details as $detail) {
                $this->stockService->recordMovement([
                    'product_id' => $detail->product_id,
                    'transaction_type' => 'sale', // ✅ sesuai service
                    'quantity' => $detail->jumlah, // ✅ field benar
                    'reference_no' => $pos->invoice_number,
                    'price' => $detail->harga,
                    'notes' => 'Penjualan via POS',
                    'user_id' => $pos->user_id ?? auth()->id(),
                    'transaction_date' => $pos->tanggal ?? $pos->created_at,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error recording stock movement for POS: ' . $e->getMessage(), [
                'pos_id' => $pos->id,
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
