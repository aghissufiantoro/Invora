<?php

use App\Http\Controllers\TokoController;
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
use App\Http\Controllers\InventoryApprovalController;
use App\Http\Controllers\Pembeli\KeranjangController;
use App\Http\Controllers\Pembeli\PesananController;
use App\Http\Controllers\Pembeli\AlamatController;
use App\Http\Controllers\Admin\PesananAdminController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\RegisterController;


/*
|--------------------------------------------------------------------------
| ROUTES APLIKASI INVORA SYSTEM
|--------------------------------------------------------------------------
| Semua route dikelompokkan berdasarkan fitur / modul agar mudah dibaca.
|--------------------------------------------------------------------------
*/

//
// Landing Page
//
Route::get('/', function () {
    return view('landing_page/index');
})->name('landing_page');

// Route::get('landing_page', [RegisterController::class, 'index'])->name('index');
// Route::get('/', [TokoController::class, 'index'])
//     ->name('landing_page.index');

//
// 🔐 AUTH & LOGIN
//
// Route::get('/', fn() => redirect()->route('login'));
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

// Halaman form register
Route::get('/register', [RegisterController::class, 'showForm'])
    ->name('register');

// Proses register
Route::post('/register', [RegisterController::class, 'register']);

//
// 🏠 DASHBOARD
//
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => redirect()->route('dashboard.index'))->name('dashboard');
    Route::get('/dashboard/index', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/owner', [ProductController::class, 'dashboard'])->name('dashboard.owner');
});


//
// 📦 PRODUK & KATEGORI
//
Route::middleware(['auth'])->group(function () {
    Route::resource('product', ProductController::class);
    Route::post('/product/ajax', [ProductController::class, 'storeAjax'])->name('product.store.ajax');

    // Custom Routes untuk Inventory Management
    Route::get('product-reorder-alert', [ProductController::class, 'reorderAlert'])->name('product.reorder-alert');
    Route::post('product/{id}/adjust-stock', [ProductController::class, 'adjustStock'])->name('product.adjust-stock');
    Route::post('product/recalculate-rop', [ProductController::class, 'recalculateAllROP'])->name('product.recalculate-rop');
    Route::get('/product/{id}/auto-recommendation', [ProductController::class, 'getAutoRecommendation'])->name('product.auto-recommendation');
    Route::post('/product/{id}/apply-auto-recommendation', [ProductController::class, 'applyAutoRecommendation'])->name('product.apply-auto-recommendation');

    // 🆕 KARYAWAN ONLY - Hitung SS & ROP (Request Approval)
    Route::post('/product/auto-calculate-all', [ProductController::class, 'autoCalculateAll'])->name('product.auto-calculate-all');

    // Kategori
    Route::resource('kategori', KategoriController::class);
    Route::post('/kategori/ajax', [KategoriController::class, 'storeAjax'])->name('kategori.store.ajax');
    Route::post('/kategori/store-ajax', [KategoriController::class, 'storeAjax'])->name('kategori.storeAjax');
});

//
// ✅ INVENTORY APPROVAL (OWNER ONLY)
//
Route::middleware(['auth'])->prefix('inventory-approval')->name('inventory-approval.')->group(function () {
    Route::get('/', [InventoryApprovalController::class, 'index'])->name('index');
    Route::post('/{id}/approve', [InventoryApprovalController::class, 'approve'])->name('approve');
    Route::post('/{id}/reject', [InventoryApprovalController::class, 'reject'])->name('reject');
});

//
// 👥 KARYAWAN
//
Route::middleware(['auth'])->group(function () {
    Route::get('/karyawan/absensi', [KaryawanController::class, 'absensi'])->name('karyawan.absensi');
    Route::post('/karyawan/absensi', [KaryawanController::class, 'absensiStore'])->name('karyawan.absen.store');
    Route::get('karyawan/{id}/slip-gaji', [KaryawanController::class, 'slipGaji'])->name('karyawan.slipGaji');
    Route::get('/karyawan/{id}/slip', [KaryawanController::class, 'slipGaji'])->name('karyawan.slip');
    Route::get('/karyawan/{id}/slip-pdf', [KaryawanController::class, 'slipPdf'])->name('karyawan.slip.pdf');
    Route::resource('karyawan', KaryawanController::class);
});

//
// 🧾 ACCOUNT
//
Route::middleware(['auth'])->group(function () {
    Route::resource('account', AccountController::class);
});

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

    // 💰 Laporan Penjualan
    Route::prefix('laporan_penjualan')->name('laporan_penjualan.')->group(function () {
        Route::get('/penjualan', [LaporanPenjualanController::class, 'index'])->name('penjualan');
        Route::get('/penjualan/pdf', [LaporanPenjualanController::class, 'exportPdf'])->name('penjualan.pdf');
        Route::get('/penjualan/excel', [LaporanPenjualanController::class, 'exportExcel'])->name('penjualan.excel');
    });
});

//
// 📅 KALENDER & EVENT
//
Route::middleware(['auth'])->group(function () {
    Route::resource('kalender', EventController::class);
    Route::get('/kalender/notifikasi', [EventController::class, 'getNotifications'])->name('kalender.notifikasi');
});

//
// 🔁 RETUR BARANG
//
Route::middleware(['auth'])->group(function () {
    Route::get('/retur', [ReturController::class, 'index'])->name('retur.index');
    Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');
    Route::post('/retur/{retur}/approve', [ReturController::class, 'approve'])->name('retur.approve');
    Route::post('/retur/{retur}/reject', [ReturController::class, 'reject'])->name('retur.reject');
});

//
// 📊 SALES VISIT TRACKING
//
Route::middleware(['auth'])->prefix('sales')->name('sales.')->group(function () {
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
    Route::post('/transaksi/masuk', [PosController::class, 'storeMasuk'])->name('transaksi.masuk');

    // History
    Route::get('/pos/history', [DetailPosController::class, 'history'])->name('pos.history');
    Route::get('/pos/detail/{id}', [DetailPosController::class, 'show'])->name('pos.detail');
    Route::get('/receipt/{id}', [DetailPosController::class, 'show'])->name('pos.receipt');
    Route::get('/history', [DetailPosController::class, 'history'])->name('pos.history');
    Route::get('/history_transaksi/index', [PosController::class, 'history'])->name('history_transaksi.history');
    Route::get('/history_transaksi', [HistoryTransaksiController::class, 'index'])->name('history_transaksi.index');
    Route::get('/history_transaksi/{id}', [HistoryTransaksiController::class, 'show'])->name('history_transaksi.show');
    Route::get('/history/{id}', [HistoryTransaksiController::class, 'show'])->name('history_transaksi.show');
});

//
// 📥 BARANG MASUK
//
Route::middleware(['auth'])->prefix('barang-masuk')->name('barang_masuk.')->group(function () {
    Route::get('/', [BarangMasukController::class, 'index'])->name('index');
    Route::get('/create', [BarangMasukController::class, 'create'])->name('create');
    Route::post('/', [BarangMasukController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [BarangMasukController::class, 'edit'])->name('edit');
    Route::put('/{id}', [BarangMasukController::class, 'update'])->name('update');
    Route::delete('/{id}', [BarangMasukController::class, 'destroy'])->name('destroy');

    // Route untuk verifikasi (owner only)
    Route::post('/{id}/verify', [BarangMasukController::class, 'verify'])->name('verify');

    // 🆕 Route untuk update harga sebelum verifikasi (owner only)
    Route::put('/{id}/update-harga', [BarangMasukController::class, 'updateHarga'])->name('update_harga');
});

//
// 🔔 NOTIFIKASI
//
Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::patch('/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    Route::delete('/clear-read', [NotificationController::class, 'clearRead'])->name('clear-read');
    Route::delete('/clear-all', [NotificationController::class, 'clearAll'])->name('clear-all');
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread-count');
    Route::get('/recent', [NotificationController::class, 'getRecent'])->name('recent');
    Route::post('/check-stock', [NotificationController::class, 'checkStock'])->name('check-stock');
});

//
// 🗑️ BARANG RUSAK
//
Route::middleware(['auth'])->prefix('barang-rusak')->name('barangrusak.')->group(function () {
    Route::get('/', [BarangRusakController::class, 'index'])->name('index');
    Route::post('/', [BarangRusakController::class, 'store'])->name('store');
    Route::post('/{id}/approve', [BarangRusakController::class, 'approve'])->name('approve');
    Route::post('/{id}/reject', [BarangRusakController::class, 'reject'])->name('reject');
    Route::delete('/{id}', [BarangRusakController::class, 'destroy'])->name('destroy');
});

//
// 📦 PURCHASE ORDER
//
Route::middleware(['auth'])->prefix('purchase-order')->name('purchase-order.')->group(function () {
    Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
    Route::get('/create', [PurchaseOrderController::class, 'create'])->name('create');
    Route::post('/', [PurchaseOrderController::class, 'store'])->name('store');
    Route::get('/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('show');
    Route::get('/{purchaseOrder}/pdf', [PurchaseOrderController::class, 'downloadPDF'])->name('pdf');
    Route::patch('/{id}/complete', [PurchaseOrderController::class, 'markAsCompleted'])->name('complete');

    // Route untuk penerimaan barang
    Route::get('/{id}/receive', [PurchaseOrderController::class, 'receive'])->name('receive');
    Route::post('/{id}/process-receive', [PurchaseOrderController::class, 'processReceive'])->name('process-receive');

    // Download PDF
    Route::get('/{purchaseOrder}/download-pdf', [PurchaseOrderController::class, 'downloadPDF'])->name('download-pdf');
});

// ─── Publik: Toko / Katalog Produk ───────────────────────────────────────────
Route::get('/', [TokoController::class, 'index'])->name('toko.index');
Route::get('/produk/{id}', [TokoController::class, 'show'])->name('toko.show');

// ─── Pembeli (harus login, role: pembeli) ────────────────────────────────────
Route::middleware(['auth', 'role:pembeli'])->prefix('pembeli')->name('pembeli.')->group(function () {

    // Keranjang
    Route::get('keranjang', [KeranjangController::class, 'index'])->name('keranjang');
    Route::post('keranjang/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('keranjang/{keranjang}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('keranjang/{keranjang}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    // Checkout & Pesanan
    Route::get('checkout', [PesananController::class, 'checkout'])->name('checkout');
    Route::post('checkout', [PesananController::class, 'prosesCheckout'])->name('checkout.proses');
    Route::get('pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{pesanan}/batalkan', [PesananController::class, 'batalkan'])->name('pesanan.batalkan');

    // Alamat Pengiriman
    Route::get('alamat', [AlamatController::class, 'index'])->name('alamat.index');
    Route::post('alamat', [AlamatController::class, 'store'])->name('alamat.store');
    Route::put('alamat/{alamat}', [AlamatController::class, 'update'])->name('alamat.update');
    Route::delete('alamat/{alamat}', [AlamatController::class, 'destroy'])->name('alamat.destroy');
});

// ─── Admin: Owner & Karyawan ─────────────────────────────────────────────────
Route::middleware(['auth', 'role:owner,karyawan'])->prefix('admin')->name('admin.')->group(function () {

    // Kelola Pesanan Online
    Route::get('pesanan', [PesananAdminController::class, 'index'])->name('pesanan.index');
    Route::get('pesanan/{pesanan}', [PesananAdminController::class, 'show'])->name('pesanan.show');
    Route::post('pesanan/{pesanan}/konfirmasi', [PesananAdminController::class, 'konfirmasi'])->name('pesanan.konfirmasi');
    Route::post('pesanan/{pesanan}/konfirmasi-bayar', [PesananAdminController::class, 'konfirmasiBayar'])->name('pesanan.konfirmasiBayar');
    Route::post('pesanan/{pesanan}/kirim', [PesananAdminController::class, 'kirim'])->name('pesanan.kirim');
    Route::post('pesanan/{pesanan}/selesai', [PesananAdminController::class, 'selesai'])->name('pesanan.selesai');
    Route::post('pesanan/{pesanan}/batalkan', [PesananAdminController::class, 'batalkan'])->name('pesanan.batalkan');

    // Notifikasi
    // Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    // Route::post('notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
    // Route::post('notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.markAllRead');
    // Route::delete('notifikasi/{id}', [NotifikasiController::class, 'destroy'])->name('notifikasi.destroy');
});

// ─── Payment Gateway Callback (tidak perlu auth / CSRF) ─────────────────────
Route::prefix('payment')->name('payment.')->group(function () {

    // Midtrans
    // Route::post('midtrans/callback', [PaymentController::class, 'midtransCallback'])
    //     ->name('midtrans.callback')
    //     ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

    Route::post('/payment/process', [PaymentController::class, 'process'])
        ->name('payment.process');

    // Redirect setelah bayar
    Route::get('success/{pesanan}', [PaymentController::class, 'success'])->name('success');
    Route::get('failed/{pesanan}', [PaymentController::class, 'failed'])->name('failed');
    Route::get('pending/{pesanan}', [PaymentController::class, 'pending'])->name('pending');
    Route::post('/payment/manual/{pesanan}', [PaymentController::class, 'manualPay'])
        ->name('payment.manual');
});


//
// 🐛 DEBUG ROUTE (Development Only - Remove in Production)
//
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