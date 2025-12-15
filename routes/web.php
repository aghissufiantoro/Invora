<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\HistoryTransaksiController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\DetailPosController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\BarangRusakController;
use App\Http\Controllers\Auth\CustomPasswordResetController;

/*
|--------------------------------------------------------------------------
| ROUTES APLIKASI INVORA SYSTEM
|--------------------------------------------------------------------------
| Semua route dikelompokkan berdasarkan fitur / modul agar mudah dibaca.
|--------------------------------------------------------------------------
*/

//
// 🔐 AUTH & LOGIN
//
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Form input email
Route::get('password/forgot', [CustomPasswordResetController::class, 'showForgotForm'])
    ->name('password.request');

// Kirim OTP
Route::post('password/send-otp', [CustomPasswordResetController::class, 'sendOTP'])
    ->name('password.send.otp');

// Form verifikasi OTP
Route::get('password/verify', [CustomPasswordResetController::class, 'showVerifyForm'])
    ->name('password.verify.form');

// Proses verifikasi OTP
Route::post('password/verify-otp', [CustomPasswordResetController::class, 'verifyOTP'])
    ->name('password.verify.otp');

// Form reset password
Route::get('password/reset', [CustomPasswordResetController::class, 'showResetForm'])
    ->name('password.reset.form');

// Proses reset password
Route::post('password/reset', [CustomPasswordResetController::class, 'resetPassword'])
    ->name('password.update');

// Kirim ulang OTP
Route::post('password/resend-otp', [CustomPasswordResetController::class, 'resendOTP'])
    ->name('password.resend.otp');

//
// 🏠 DASHBOARD
//
Route::get('/dashboard', fn() => redirect()->route('dashboard.index'))->name('dashboard');
Route::get('/dashboard/index', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/dashboard/owner', [ProductController::class, 'dashboard'])->name('dashboard.owner');

//
// 📦 PRODUK & KATEGORI
//
Route::resource('product', ProductController::class);
Route::post('/product/ajax', [ProductController::class, 'storeAjax'])->name('product.store.ajax');

Route::resource('kategori', KategoriController::class);
Route::post('/kategori/ajax', [KategoriController::class, 'storeAjax'])->name('kategori.store.ajax');
Route::post('/kategori/store-ajax', [KategoriController::class, 'storeAjax'])->name('kategori.storeAjax');

// Custom Routes untuk Inventory Management
Route::get('product-reorder-alert', [ProductController::class, 'reorderAlert'])->name('product.reorder-alert');
Route::post('product/{id}/adjust-stock', [ProductController::class, 'adjustStock'])->name('product.adjust-stock');
Route::post('product/recalculate-rop', [ProductController::class, 'recalculateAllROP'])->name('product.recalculate-rop');
Route::get('/product/{id}/auto-recommendation', [ProductController::class, 'getAutoRecommendation'])->name('product.auto-recommendation');
Route::post('/product/{id}/apply-auto-recommendation', [ProductController::class, 'applyAutoRecommendation'])->name('product.apply-auto-recommendation');
Route::post('/product/auto-calculate-all', [ProductController::class, 'autoCalculateAll'])->name('product.auto-calculate-all');

//
// 👥 KARYAWAN
//
Route::get('/karyawan/absensi', [KaryawanController::class, 'absensi'])->name('karyawan.absensi');
Route::post('/karyawan/absensi', [KaryawanController::class, 'absensiStore'])->name('karyawan.absen.store');
Route::get('karyawan/{id}/slip-gaji', [App\Http\Controllers\KaryawanController::class, 'slipGaji'])->name('karyawan.slipGaji');
Route::get('/karyawan/{id}/slip', [KaryawanController::class, 'slipGaji'])
    ->name('karyawan.slip');

Route::get('/karyawan/{id}/slip-pdf', [KaryawanController::class, 'slipPdf'])
    ->name('karyawan.slip.pdf');

Route::resource('karyawan', KaryawanController::class);



// 🧾 ACCOUNT
Route::resource('account', AccountController::class);
//
// 📊 LAPORAN
//
Route::middleware(['auth'])->group(function () {
    // 🆕 Laporan Stock Movement
    Route::prefix('laporan_stok')->name('laporan_stok.')->group(function () {
        Route::get('/', [LaporanStokController::class, 'index'])->name('index');
        Route::get('/kartu-stok', [LaporanStokController::class, 'stockCard'])->name('kartu');
        Route::get('/ringkasan', [LaporanStokController::class, 'summary'])->name('ringkasan');
        Route::get('/export-pdf', [LaporanStokController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [LaporanStokController::class, 'exportExcel'])->name('export-excel');
    });
});

// 💰 Laporan Penjualan
Route::prefix('laporan_penjualan')->group(function () {
    Route::get('/penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan_penjualan.penjualan');
    Route::get('/penjualan/pdf', [LaporanPenjualanController::class, 'exportPdf'])->name('laporan_penjualan.penjualan.pdf');
    Route::get('/penjualan/excel', [LaporanPenjualanController::class, 'exportExcel'])->name('laporan_penjualan.penjualan.excel');
});

// 📅 KALENDER & EVENT
Route::resource('kalender', EventController::class);
Route::get('/kalender/notifikasi', [EventController::class, 'getNotifications'])->name('kalender.notifikasi');

// 🔁 RETUR BARANG
Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');
Route::post('/retur/{retur}/approve', [ReturController::class, 'approve'])->name('retur.approve');
Route::post('/retur/{retur}/reject', [ReturController::class, 'reject'])->name('retur.reject');

// 📊 Sales Visit Tracking
Route::prefix('sales')->name('sales.')->group(function () {
    Route::get('/', [SalesController::class, 'index'])->name('index');
    Route::get('/create', [SalesController::class, 'create'])->name('create');
    Route::post('/', [SalesController::class, 'store'])->name('store');
    Route::get('/{sales}/edit', [SalesController::class, 'edit'])->name('edit');
    Route::put('/{sales}', [SalesController::class, 'update'])->name('update');
    Route::delete('/{sales}', [SalesController::class, 'destroy'])->name('destroy');
});

//
// 💵 TRANSAKSI & POS
//
Route::middleware(['auth'])->group(function () {
    // POS Main
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');

    // Cart Management
    Route::post('/pos/add', [PosController::class, 'addToCart'])->name('pos.add');
    Route::patch('/pos/update/{productId}', [PosController::class, 'updateCart'])->name('pos.update');
    Route::delete('/pos/remove/{productId}', [PosController::class, 'removeFromCart'])->name('pos.remove');
    Route::post('/pos/clear', [PosController::class, 'clearCart'])->name('pos.clear');

    // Checkout & Receipt
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');

    // Transaction Management
    Route::post('/pos/cancel/{id}', [PosController::class, 'cancelTransaction'])->name('pos.cancel');

    // History
    Route::get('/pos/history', [DetailPosController::class, 'history'])->name('pos.history');
    Route::get('/pos/detail/{id}', [DetailPosController::class, 'show'])->name('pos.detail');

    // Detail dan Struk Transaksi
    Route::get('/receipt/{id}', [DetailPosController::class, 'show'])->name('pos.receipt');
    Route::get('/history', [DetailPosController::class, 'history'])->name('pos.history');

    Route::post('/transaksi/masuk', [PosController::class, 'storeMasuk'])->name('transaksi.masuk');
    Route::get('/history_transaksi/index', [PosController::class, 'history'])->name('history_transaksi.history');
    Route::get('/history_transaksi', [HistoryTransaksiController::class, 'index'])->name('history_transaksi.index');
    Route::get('/history_transaksi/{id}', [HistoryTransaksiController::class, 'show'])->name('history_transaksi.show');
    Route::get('/history/{id}', [HistoryTransaksiController::class, 'show'])->name('history_transaksi.show');
});

//
// 📥 BARANG MASUK
//
Route::middleware(['auth'])->group(function () {
    Route::get('/barang-masuk', [BarangMasukController::class, 'index'])->name('barang_masuk.index');
    Route::get('/barang-masuk/create', [BarangMasukController::class, 'create'])->name('barang_masuk.create');
    Route::post('/barang-masuk', [BarangMasukController::class, 'store'])->name('barang_masuk.store');
    Route::get('/barang-masuk/{id}/edit', [BarangMasukController::class, 'edit'])->name('barang_masuk.edit');
    Route::put('/barang-masuk/{id}', [BarangMasukController::class, 'update'])->name('barang_masuk.update');

    // Route untuk verifikasi (owner only)
    Route::post('/barang-masuk/{id}/verify', [BarangMasukController::class, 'verify'])->name('barang_masuk.verify');

    // Route untuk delete (owner only)
    Route::delete('/barang-masuk/{id}', [BarangMasukController::class, 'destroy'])->name('barang_masuk.destroy');

    // 🆕 Route BARU untuk update harga sebelum verifikasi (owner only)
    Route::put('/barang-masuk/{id}/update-harga', [BarangMasukController::class, 'updateHarga'])->name('barang_masuk.update_harga');
});


//
// 🔔 NOTIFIKASI
//
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/clear-read', [NotificationController::class, 'clearRead'])->name('notifications.clear-read');
    Route::delete('/notifications/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');
    Route::post('/notifications/check-stock', [NotificationController::class, 'checkStock'])->name('notifications.check-stock');
});

// 
// BARANG RUSAK
// 
// BARANG RUSAK
Route::middleware(['auth'])->group(function () {

    Route::get('/barang-rusak', [BarangRusakController::class, 'index'])->name('barangrusak.index');

    Route::post('/barang-rusak', [BarangRusakController::class, 'store'])->name('barangrusak.store');

    Route::post('/barang-rusak/{id}/approve', [BarangRusakController::class, 'approve'])->name('barangrusak.approve');

    Route::post('/barang-rusak/{id}/reject', [BarangRusakController::class, 'reject'])->name('barangrusak.reject');

    Route::delete('/barang-rusak/{id}', [BarangRusakController::class, 'destroy'])->name('barangrusak.destroy');

});


// 📦 PURCHASE ORDER
//
Route::middleware(['auth'])->group(function () {
    Route::prefix('purchase-order')->name('purchase-order.')->group(function () {
        Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
        Route::get('/create', [PurchaseOrderController::class, 'create'])->name('create');
        Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
        Route::patch('/{id}/complete', [PurchaseOrderController::class, 'markAsCompleted'])
            ->name('complete');
        Route::get('/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
        Route::get('/{purchaseOrder}/pdf', [PurchaseOrderController::class, 'downloadPDF'])->name('pdf');
        Route::resource('purchase-order', PurchaseOrderController::class);

        // Route untuk penerimaan barang
        Route::get('/{id}/receive', [PurchaseOrderController::class, 'receive'])
            ->name('receive');


        Route::post('/{id}/process-receive', [PurchaseOrderController::class, 'processReceive'])
            ->name('process-receive');

        Route::get('purchase-order/{purchaseOrder}/download-pdf', [PurchaseOrderController::class, 'downloadPDF'])
            ->name('download-pdf');

        // Backward compatibility
        Route::patch('purchase-order/{id}/complete', [PurchaseOrderController::class, 'markAsCompleted'])
            ->name('complete');
    });

    Route::get('/debug-detail-pos', function () {
        try {
            // 1. Cek apakah tabel exists
            $tables = DB::select("SHOW TABLES LIKE '%pos%'");

            // 2. Cek struktur tabel detail_pos
            $structure = DB::select('DESCRIBE detail_pos');

            // 3. Cek total data
            $count = DB::table('detail_pos')->count();

            // 4. Ambil 3 sample data
            $samples = DB::table('detail_pos')->limit(3)->get();

            // 5. Cek relasi ke products
            $withProducts = DB::table('detail_pos')
                ->join('products', 'detail_pos.product_id', '=', 'products.id')
                ->select('detail_pos.*', 'products.nama as product_name')
                ->limit(3)
                ->get();

            return response()->json([
                'status' => 'success',
                'tables_found' => $tables,
                'table_structure' => $structure,
                'total_records' => $count,
                'sample_data' => $samples,
                'with_products' => $withProducts,
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500, [], JSON_PRETTY_PRINT);
        }
    });
});

