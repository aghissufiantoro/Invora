<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION 4
 * Tabel pesanan online dari pembeli.
 * Berbeda dengan tabel `pos` yang dipakai kasir offline.
 * Tabel ini khusus transaksi online (website).
 */
return new class extends Migration {
    public function up(): void
    {
        // ─── Pesanan Online ───────────────────────────────────────────
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan', 30)->unique(); // INV-20260501-0001

            // Siapa yang pesan
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');

            // Jenis pengiriman
            $table->enum('jenis_pengiriman', ['ambil_di_toko', 'pesan_antar'])->default('ambil_di_toko');

            // Alamat pengiriman (jika pesan_antar)
            $table->foreignId('alamat_id')->nullable()->constrained('alamat_pengiriman')->onDelete('set null');
            // Snapshot alamat saat order dibuat, agar tidak berubah jika alamat dihapus user
            $table->text('snapshot_alamat')->nullable();

            // Status pesanan
            $table->enum('status', [
                'menunggu_pembayaran',  // setelah checkout, sebelum bayar
                'dibayar',             // pembayaran dikonfirmasi
                'diproses',            // kasir/owner konfirmasi, sedang disiapkan
                'dikirim',             // sedang dikirim kurir
                'selesai',             // sudah diterima pembeli
                'dibatalkan',          // dibatalkan
            ])->default('menunggu_pembayaran');

            // Pembayaran (Midtrans/Xendit)
            $table->enum('metode_bayar', ['transfer', 'cod', 'midtrans', 'xendit'])->default('midtrans');
            $table->enum('status_bayar', ['belum_bayar', 'sudah_bayar', 'gagal', 'dikembalikan'])->default('belum_bayar');
            $table->string('payment_token')->nullable();     // token dari Midtrans/Xendit
            $table->string('payment_url')->nullable();       // URL redirect ke payment page
            $table->string('payment_ref')->nullable();       // referensi dari gateway
            $table->timestamp('dibayar_pada')->nullable();

            // Nominal
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('ongkos_kirim', 10, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);

            // Tracking internal
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->text('catatan_pembeli')->nullable();
            $table->text('catatan_toko')->nullable();
            $table->text('alasan_batal')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'created_at']);
        });

        // ─── Detail Item Pesanan ──────────────────────────────────────
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');

            // Snapshot produk saat dipesan (harga bisa berubah di kemudian hari)
            $table->string('nama_produk');
            $table->decimal('harga_satuan', 15, 2);
            $table->integer('jumlah');
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            $table->index('pesanan_id');
        });

        // ─── Riwayat Status Pesanan ───────────────────────────────────
        Schema::create('riwayat_status_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->onDelete('set null');
            $table->string('status_lama')->nullable();
            $table->string('status_baru');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_pesanan');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
    }
};