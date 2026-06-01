<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Pesanan extends Model
{
    use SoftDeletes;

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'jenis_pengiriman',
        'alamat_id',
        'snapshot_alamat',
        'status',
        'metode_bayar',
        'status_bayar',
        'payment_token',
        'payment_url',
        'payment_ref',
        'dibayar_pada',
        'subtotal',
        'ongkos_kirim',
        'total',
        'diproses_oleh',
        'catatan_pembeli',
        'catatan_toko',
        'alasan_batal',
    ];

    protected $casts = [
        'dibayar_pada' => 'datetime',
        'subtotal' => 'decimal:2',
        'ongkos_kirim' => 'decimal:2',
        'total' => 'decimal:2',
        'snapshot_alamat' => 'array',
    ];

    // ─── Label Status ─────────────────────────────────────────────────
    public const STATUS_LABELS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'dibayar' => 'Sudah Dibayar',
        'diproses' => 'Sedang Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_COLORS = [
        'menunggu_pembayaran' => 'warning',
        'dibayar' => 'info',
        'diproses' => 'primary',
        'dikirim' => 'purple',
        'selesai' => 'success',
        'dibatalkan' => 'danger',
    ];

    // ─── Generate kode pesanan unik ──────────────────────────────────
    public static function generateKode(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';
        $last = static::where('kode_pesanan', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $next = $last ? (int) substr($last->kode_pesanan, -4) + 1 : 1;
        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    // ─── Aksesor ─────────────────────────────────────────────────────
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    public function isPesanAntar(): bool
    {
        return $this->jenis_pengiriman === 'pesan_antar';
    }

    public function sudahBayar(): bool
    {
        return $this->status_bayar === 'sudah_bayar';
    }

    // ─── Relasi ──────────────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alamat(): BelongsTo
    {
        return $this->belongsTo(AlamatPengiriman::class, 'alamat_id');
    }

    public function diprosesoleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPesanan::class, 'pesanan_id');
    }

    public function paymentLogs(): HasMany
    {
        return $this->hasMany(PaymentLog::class, 'pesanan_id');
    }

    // ─── Scopes ──────────────────────────────────────────────────────
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBaru($query)
    {
        return $query->whereIn('status', ['menunggu_pembayaran', 'dibayar']);
    }

    // ─── Ubah Status + Catat Riwayat ─────────────────────────────────
    public function ubahStatus(string $statusBaru, ?int $userId = null, ?string $keterangan = null): void
    {
        $statusLama = $this->status;
        $this->update(['status' => $statusBaru]);

        $this->riwayatStatus()->create([
            'diubah_oleh' => $userId ?? auth()->id(),
            'status_lama' => $statusLama,
            'status_baru' => $statusBaru,
            'keterangan' => $keterangan,
        ]);
    }
}