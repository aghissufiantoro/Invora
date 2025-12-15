// database/migrations/xxxx_add_inventory_fields_to_products_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Hanya tambahkan field yang BELUM ada
            // stok dan rop sudah ada, jadi skip

            $table->integer('safety_stock')->default(10)->after('stok');
            $table->integer('lead_time_days')->default(3)->after('rop');
            $table->decimal('avg_daily_usage', 8, 2)->default(5)->after('lead_time_days');
            $table->decimal('max_daily_usage', 8, 2)->nullable()->after('avg_daily_usage');
            $table->integer('maximum_stock')->nullable()->after('max_daily_usage');
            $table->enum('stock_status', ['normal', 'reorder', 'low', 'critical'])->default('normal')->after('maximum_stock');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'safety_stock',
                'lead_time_days',
                'avg_daily_usage',
                'max_daily_usage',
                'maximum_stock',
                'stock_status'
            ]);
        });
    }
};