<?php
// ============================================================
// app/Models/RiwayatStatusPesanan.php
// ============================================================

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPesanan extends Model
{
    protected $table = 'riwayat_status_pesanan';

    protected $fillable = ['pesanan_id', 'diubah_oleh', 'status_lama', 'status_baru', 'keterangan'];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function diubahOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh');
    }
}