<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION 2
 * Tabel alamat pengiriman milik pembeli.
 * Pembeli bisa punya banyak alamat, dan memilih saat checkout.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('alamat_pengiriman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('label', 50)->default('Rumah');   // Rumah, Kantor, Kos, dll
            $table->string('nama_penerima');
            $table->string('no_hp', 20);
            $table->text('alamat_lengkap');
            $table->string('kecamatan', 100)->nullable();
            $table->string('kota', 100);
            $table->string('provinsi', 100);
            $table->string('kode_pos', 10)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_pengiriman');
    }
};