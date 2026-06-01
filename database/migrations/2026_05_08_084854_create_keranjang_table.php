<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION 3
 * Keranjang belanja pembeli sebelum checkout.
 * Referensikan ke tabel `products` yang sudah ada di invora_db.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('jumlah')->default(1);
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Satu user hanya boleh punya 1 baris per produk
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};