<?php
// ============================================================
// app/Models/PaymentLog.php
// ============================================================

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentLog extends Model
{
    protected $table = 'payment_logs';

    protected $fillable = [
        'pesanan_id',
        'gateway',
        'transaction_id',
        'order_id',
        'status',
        'gross_amount',
        'payment_type',
        'raw_response',
    ];

    protected $casts = [
        'raw_response' => 'array',
        'gross_amount' => 'decimal:2',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}