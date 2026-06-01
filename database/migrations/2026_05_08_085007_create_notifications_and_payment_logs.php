<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION 5
 * - Tabel notifikasi (untuk kasir/owner saat ada pesanan baru)
 * - Tabel log transaksi payment gateway (Midtrans/Xendit)
 */
return new class extends Migration {
    public function up(): void
    {
        // ─── Notifikasi ───────────────────────────────────────────────
        // Digunakan oleh Laravel Notification system (database channel)
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');           // class Notification yang dipakai
            $table->morphs('notifiable');     // user yang dituju (owner/kasir)
            $table->text('data');             // JSON isi notifikasi
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
        });

        // ─── Log Payment Gateway ──────────────────────────────────────
        // Menyimpan semua callback/webhook dari Midtrans atau Xendit
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->enum('gateway', ['midtrans', 'xendit', 'manual']);
            $table->string('transaction_id')->nullable();     // ID dari gateway
            $table->string('order_id')->nullable();           // kode_pesanan kita
            $table->string('status')->nullable();             // settlement, pending, cancel, dll
            $table->decimal('gross_amount', 15, 2)->nullable();
            $table->string('payment_type')->nullable();       // bank_transfer, gopay, dll
            $table->json('raw_response')->nullable();         // full response JSON dari gateway
            $table->timestamps();

            $table->index('pesanan_id');
            $table->index('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
        Schema::dropIfExists('notifications');
    }
};