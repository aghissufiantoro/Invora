<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Pastikan kolom kategori_id sudah ada dan tipenya sesuai (biasanya unsignedBigInteger)
            $table->unsignedBigInteger('kategori_id')->change();

            // Tambahkan foreign key
            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategoris')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
        });
    }
};
