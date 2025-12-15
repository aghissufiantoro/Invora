<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('barang_masuk', function (Blueprint $table) {
            // Jika belum ada kolom status, tambahkan
            if (!Schema::hasColumn('barang_masuk', 'status')) {
                $table->enum('status', ['pending', 'verified'])->default('pending')->after('keterangan');
            }

            // Ubah harga_beli menjadi nullable karena akan diisi owner sebelum verifikasi
            $table->decimal('harga_beli', 15, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('barang_masuk', function (Blueprint $table) {
            $table->decimal('harga_beli', 15, 2)->default(0)->change();
        });
    }
};