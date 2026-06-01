<?php
// ============================================================
// app/Models/Keranjang.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $fillable = ['user_id', 'product_id', 'jumlah', 'catatan'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function getSubtotalAttribute(): float
    {
        return $this->jumlah * ($this->produk->harga ?? 0);
    }
}