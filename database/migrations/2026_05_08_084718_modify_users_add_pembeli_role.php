<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * MIGRATION 1
 * Modifikasi tabel `users` yang sudah ada:
 * - Tambah role 'pembeli' ke enum
 * - Tambah kolom phone dan avatar
 *
 * Tabel users existing sudah punya:
 * id, name, role (owner/karyawan), username, email, password, dst
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ubah kolom role agar mendukung 'pembeli' juga
            // MySQL: ubah tipe kolom
            $table->string('role')->default('pembeli')->change();
            // Tambah kolom baru untuk kebutuhan pembeli
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('avatar')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('owner')->change();
            $table->dropColumn(['phone', 'avatar']);
        });
    }
};