<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use illuminate\Support\Carbon;
use App\Models\Product;
use App\Models\Kategori;
use App\Services\StockMovementService;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    protected $stockService;

    public function __construct(StockMovementService $stockService)
    {
        $this->stockService = $stockService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('kategori');

        if ($request->has('status') && $request->status != '') {
            $query->where('stock_status', $request->status);
        }

        if ($request->has('kategori_id') && $request->kategori_id != '') {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();
        $kategori = Kategori::all();

        $stats = [
            'total' => Product::count(),
            'normal' => Product::where('stock_status', 'normal')->count(),
            'reorder' => Product::where('stock_status', 'reorder')->count(),
            'low' => Product::where('stock_status', 'low')->count(),
            'critical' => Product::where('stock_status', 'critical')->count(),
            'total_value' => Product::sum(DB::raw('stok * harga')),
        ];

        return view('product.index', compact('products', 'kategori', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('product.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_product' => 'nullable|string|max:50|unique:products,kode_product',
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0'
        ]);

        $avgDailySales = $request->avg_daily_usage;
        $leadTime = $request->lead_time_days;
        $safetyStock = $request->safety_stock;
        $rop = ($avgDailySales * $leadTime) + $safetyStock;

        $product = Product::create([
            'kode_product' => $request->kode_product,
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        if ($request->stok > 0) {
            try {
                $this->stockService->recordMovement([
                    'product_id' => $product->id,
                    'transaction_type' => 'adjustment_plus',
                    'quantity' => $request->stok,
                    'price' => $request->harga,
                    'notes' => 'Stok awal saat product dibuat',
                    'reference_no' => 'PRD-INIT-' . $product->id,
                    'user_id' => auth()->id(),
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to record stock movement: ' . $e->getMessage());
            }
        }

        $product->updateStockStatus();

        if ($product->needsReorder()) {
            return redirect()->route('product.index')
                ->with('warning', "⚠️ Product '{$product->nama}' memerlukan reorder! Stok saat ini: {$product->stok}, ROP: {$product->rop}");
        }

        return redirect()->route('product.index')
            ->with('success', "✅ Product '{$product->nama}' berhasil ditambahkan.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('kategori')->findOrFail($id);

        $info = [
            'days_until_stockout' => $product->getDaysUntilStockout(),
            'recommended_order_qty' => $product->getRecommendedOrderQuantity(),
            'stock_value' => $product->stok * $product->harga,
        ];

        return view('product.show', compact('product', 'info'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $kategori = Kategori::all();
        return view('product.edit', compact('product', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_product' => 'nullable|string|max:50|unique:products,kode_product,' . $id,
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0'
        ]);

        $product = Product::findOrFail($id);

        $oldStock = $product->stok;
        $newStock = $request->stok;

        $avgDailySales = $request->avg_daily_usage;
        $leadTime = $request->lead_time_days;
        $safetyStock = $request->safety_stock;
        $rop = ($avgDailySales * $leadTime) + $safetyStock;

        $product->update([
            'kode_product' => $request->kode_product,
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id,
            'harga' => $request->harga,
            'stok' => $newStock
        ]);

        if ($oldStock != $newStock) {
            $difference = $newStock - $oldStock;
            $transactionType = $difference > 0 ? 'adjustment_plus' : 'adjustment_minus';

            try {
                $this->stockService->recordMovement([
                    'product_id' => $product->id,
                    'transaction_type' => $transactionType,
                    'quantity' => abs($difference),
                    'price' => $request->harga,
                    'notes' => "Adjustment stok dari edit product. Stok lama: {$oldStock}, Stok baru: {$newStock}",
                    'reference_no' => 'PRD-EDIT-' . $product->id . '-' . now()->timestamp,
                    'user_id' => auth()->id(),
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to record stock movement on update: ' . $e->getMessage());
            }
        }

        $product->updateStockStatus();

        if ($product->needsReorder()) {
            return redirect()->route('product.index')
                ->with('warning', "⚠️ Product '{$product->nama}' memerlukan reorder! Stok saat ini: {$product->stok}, ROP: {$product->rop}");
        }

        return redirect()->route('product.index')
            ->with('success', "✅ Product '{$product->nama}' berhasil diupdate.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $nama = $product->nama;

        if ($product->stok > 0) {
            try {
                $this->stockService->recordMovement([
                    'product_id' => $product->id,
                    'transaction_type' => 'adjustment_minus',
                    'quantity' => $product->stok,
                    'price' => $product->harga,
                    'notes' => "Product dihapus dari sistem. Stok terakhir: {$product->stok}",
                    'reference_no' => 'PRD-DEL-' . $product->id . '-' . now()->timestamp,
                    'user_id' => auth()->id(),
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to record stock movement on delete: ' . $e->getMessage());
            }
        }

        $product->delete();

        return redirect()->route('product.index')
            ->with('success', "🗑️ Product '{$nama}' berhasil dihapus.");
    }

    /**
     * Tampilkan produk yang perlu reorder
     */
    public function reorderAlert()
    {
        $products = Product::with('kategori')
            ->needsReorder()
            ->orderBy('stock_status', 'desc')
            ->orderBy('stok', 'asc')
            ->get();

        $stats = [
            'reorder' => Product::where('stock_status', 'reorder')->count(),
            'critical' => Product::where('stock_status', 'critical')->count(),
            'low' => Product::where('stock_status', 'low')->count(),
        ];

        return view('product.reorder-alert', compact('products', 'stats'));
    }

    /**
     * Adjust stock (untuk receiving/adjustment)
     */
    public function adjustStock(Request $request, string $id)
    {
        $request->validate([
            'quantity' => 'required|integer|not_in:0',
            'type' => 'required|in:add,subtract',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($id);

        try {
            $quantity = abs($request->quantity);
            $oldStock = $product->stok;

            if ($request->type === 'add') {
                $product->increaseStock($quantity);
                $transactionType = 'adjustment_plus';
                $message = "✅ Stok '{$product->nama}' berhasil ditambah {$quantity} unit. Stok sekarang: {$product->stok}";
            } else {
                $product->decreaseStock($quantity);
                $transactionType = 'adjustment_minus';
                $message = "✅ Stok '{$product->nama}' berhasil dikurangi {$quantity} unit. Stok sekarang: {$product->stok}";
            }

            $this->stockService->recordMovement([
                'product_id' => $product->id,
                'transaction_type' => $transactionType,
                'quantity' => $quantity,
                'price' => $product->harga,
                'notes' => $request->notes ?? "Manual stock adjustment via adjust stock button",
                'reference_no' => 'ADJ-' . $product->id . '-' . now()->timestamp,
                'user_id' => auth()->id(),
            ]);

            return back()->with('success', $message);

        } catch (\Exception $e) {
            return back()->with('error', '❌ ' . $e->getMessage());
        }
    }

    /**
     * Recalculate ROP untuk semua produk
     */
    public function recalculateAllROP()
    {
        $products = Product::all();
        $updated = 0;

        foreach ($products as $product) {
            if ($product->avg_daily_usage && $product->lead_time_days && $product->safety_stock) {
                $product->updateReorderPoint();
                $product->updateStockStatus();
                $updated++;
            }
        }

        return back()->with('success', "✅ ROP berhasil dihitung ulang untuk {$updated} produk.");
    }


    public function calculateInventoryMetrics($productId, $startDate = null, $endDate = null)
    {
        try {
            $quantityColumn = $this->detectQuantityColumn();
            $productIdColumn = $this->detectProductIdColumn();

            \Log::info("=== START CALCULATION FOR PRODUCT {$productId} ===");

            // STEP 1: Query transaksi mentah (per baris)
            $query = DB::table('detail_pos')
                ->where($productIdColumn, $productId);

            // Filter tanggal
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }

            $rawSales = $query->select($quantityColumn, 'created_at')->get();

            if ($rawSales->isEmpty()) {
                return [
                    'success' => false,
                    'error' => "Tidak ada data transaksi",
                ];
            }

            \Log::info("RAW SALES:", [
                'count' => $rawSales->count(),
                'total_qty' => $rawSales->sum($quantityColumn),
            ]);

            // STEP 2: Tentukan rentang periode
            $periodStart = $startDate
                ? Carbon::parse($startDate)->startOfDay()
                : Carbon::parse($rawSales->min('created_at'))->startOfDay();

            $periodEnd = $endDate
                ? Carbon::parse($endDate)->endOfDay()
                : Carbon::parse($rawSales->max('created_at'))->endOfDay();

            $totalDays = $periodStart->diffInDays($periodEnd) + 1;

            // STEP 3: Group by tanggal
            $dailySales = $rawSales->groupBy(function ($row) {
                return Carbon::parse($row->created_at)->format('Y-m-d');
            })->map(function ($items) use ($quantityColumn) {
                return $items->sum($quantityColumn);
            });

            // STEP 4: Hitung statistik
            $salesDays = $dailySales->count();       // hari yang ada transaksi
            $totalSales = $dailySales->sum();        // total qty
            $maxDailySales = $salesDays ? $dailySales->max() : 0;

            // Rata-rata termasuk hari tanpa penjualan
            $avgDailyDemand = $totalDays > 0 ? $totalSales / $totalDays : 0;

            // STEP 5: Ambil lead time
            $product = Product::find($productId);
            $leadTime = $product->lead_time_days ?? 1;

            // Safety Stock = (Max - Avg) × LT
            $variance = max(0, $maxDailySales - round($avgDailyDemand,3));
            $safetyStockExact = $variance * $leadTime;
            $safetyStock = max(1, round($safetyStockExact,3));

            // Reorder Point = (Avg × LT) + SS
            $reorderPointExact = ($avgDailyDemand * $leadTime) + $safetyStock;
            $reorderPoint = round($reorderPointExact,3);

            // LOG
            \Log::info("FINAL STATS PRODUCT {$productId}", [
                'total_days' => $totalDays,
                'sales_days' => $salesDays,
                'max_daily' => $maxDailySales,
                'avg_daily' => $avgDailyDemand,
                'total_sales' => $totalSales,
                'lead_time' => $leadTime,
                'ss_exact' => $safetyStockExact,
                'rop_exact' => $reorderPointExact
            ]);

            return [
                'success' => true,
                'avg_daily_sales' => round($avgDailyDemand, 3),
                'max_daily_sales' => $maxDailySales,
                'min_daily_sales' => $dailySales->min() ?? 0, // tambahkan min
                'total_sold' => $totalSales,
                'safety_stock' => $safetyStock,
                'reorder_point' => $reorderPoint,
                'lead_time' => $leadTime,
                'total_days' => $totalDays,
                'active_days' => $salesDays,
                'active_ratio' => round(($salesDays / $totalDays) * 100, 1),
                'first_sale' => $dailySales->keys()->first(),
                'last_sale' => $dailySales->keys()->last(),
                'daily_sales' => $dailySales,
            ];


        } catch (\Exception $e) {
            \Log::error("ERROR compute inventory metrics: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }


    /**
     * HELPER: Deteksi nama kolom quantity otomatis
     */
    private function detectQuantityColumn()
    {
        try {
            $columns = DB::select('DESCRIBE detail_pos');
            $columnNames = array_map(function ($col) {
                return $col->Field;
            }, $columns);

            // Cek kemungkinan nama kolom quantity
            $possibleNames = ['jumlah', 'qty', 'quantity', 'jumlah_barang', 'qty_sold', 'amount'];

            foreach ($possibleNames as $name) {
                if (in_array($name, $columnNames)) {
                    \Log::info("✓ Detected quantity column: {$name}");
                    return $name;
                }
            }

            // Default fallback
            \Log::warning("⚠ Quantity column not detected, using 'jumlah' as default. Available columns: " . implode(', ', $columnNames));
            return 'jumlah';

        } catch (\Exception $e) {
            \Log::error("Error detecting quantity column: " . $e->getMessage());
            return 'jumlah';
        }
    }

    /**
     * HELPER: Deteksi nama kolom product_id otomatis
     */
    private function detectProductIdColumn()
    {
        try {
            $columns = DB::select('DESCRIBE detail_pos');
            $columnNames = array_map(function ($col) {
                return $col->Field;
            }, $columns);

            // Cek kemungkinan nama kolom product_id
            $possibleNames = ['product_id', 'produk_id', 'barang_id', 'id_product', 'id_produk'];

            foreach ($possibleNames as $name) {
                if (in_array($name, $columnNames)) {
                    \Log::info("✓ Detected product_id column: {$name}");
                    return $name;
                }
            }

            \Log::warning("⚠ Product_id column not detected, using 'product_id' as default. Available columns: " . implode(', ', $columnNames));
            return 'product_id';

        } catch (\Exception $e) {
            \Log::error("Error detecting product_id column: " . $e->getMessage());
            return 'product_id';
        }
    }

    /**
     * Auto-calculate semua produk
     */
    public function autoCalculateAll()
    {
        $products = Product::all();
        $results = [
            'updated' => [],
            'failed' => [],
            'skipped' => [],
        ];

        // Cek apakah tabel detail_pos ada data
        $totalSalesRecords = DB::table('detail_pos')->count();

        \Log::info("=== START AUTO CALCULATE ALL ===");
        \Log::info("Total products: {$products->count()}, Total sales records: {$totalSalesRecords}");

        if ($totalSalesRecords == 0) {
            return back()->with('warning', '⚠️ <strong>Tidak ada data penjualan</strong><br>Tabel <code>detail_pos</code> masih kosong. Silakan lakukan transaksi penjualan terlebih dahulu.');
        }

        foreach ($products as $product) {
            // Skip produk yang tidak pernah terjual
            $hasSales = DB::table('detail_pos')
                ->where($this->detectProductIdColumn(), $product->id)
                ->exists();

            if (!$hasSales) {
                $results['skipped'][] = $product->nama;
                \Log::info("Product '{$product->nama}' (ID: {$product->id}): SKIPPED - No sales history");
                continue;
            }

            $result = $this->calculateInventoryMetrics($product->id);

            if (isset($result['success']) && $result['success']) {
                $oldSS = $product->safety_stock;
                $oldROP = $product->rop;

                $product->update([
                    'safety_stock' => $result['safety_stock'],
                    'rop' => $result['reorder_point'],
                    'avg_daily_usage' => $result['avg_daily_sales'],
                    'max_daily_usage' => $result['max_daily_sales'],
                ]);

                $product->updateStockStatus();

                $results['updated'][] = [
                    'nama' => $product->nama,
                    'old_ss' => $oldSS,
                    'new_ss' => $result['safety_stock'],
                    'old_rop' => $oldROP,
                    'new_rop' => $result['reorder_point'],
                    'avg_sales' => $result['avg_daily_sales'],
                    'active_days' => $result['active_days'],
                    'total_days' => $result['total_days'],
                    'first_sale' => $result['first_sale'],
                    'last_sale' => $result['last_sale'],
                ];

                \Log::info("Product '{$product->nama}' (ID: {$product->id}): SUCCESS");
            } else {
                $results['failed'][] = [
                    'nama' => $product->nama,
                    'reason' => $result['error'] ?? 'Unknown error',
                    'active_days' => $result['active_days'] ?? 0,
                    'message' => $result['message'] ?? '',
                ];

                \Log::warning("Product '{$product->nama}' (ID: {$product->id}): FAILED - {$result['error']}");
            }
        }

        \Log::info("=== END AUTO CALCULATE ===");
        \Log::info("Updated: " . count($results['updated']) . ", Failed: " . count($results['failed']) . ", Skipped: " . count($results['skipped']));

        // Buat pesan HTML
        $message = "";

        if (count($results['updated']) > 0) {
            $message .= "<div class='alert alert-success'>";
            $message .= "<h5 class='alert-heading'>✅ Berhasil Update " . count($results['updated']) . " Produk</h5>";
            $message .= "<hr>";
            $message .= "<div class='table-responsive'>";
            $message .= "<table class='table table-sm table-bordered table-hover mb-0'>";
            $message .= "<thead class='table-light'><tr><th>Produk</th><th>Safety Stock</th><th>ROP</th><th>Avg Sales</th><th>Periode Data</th></tr></thead><tbody>";

            foreach (array_slice($results['updated'], 0, 15) as $item) {
                $ssChange = $item['new_ss'] - $item['old_ss'];
                $ropChange = $item['new_rop'] - $item['old_rop'];

                $firstDate = date('d/m/Y', strtotime($item['first_sale']));
                $lastDate = date('d/m/Y', strtotime($item['last_sale']));

                $message .= "<tr>";
                $message .= "<td><strong>{$item['nama']}</strong></td>";
                $message .= "<td><span class='text-muted'>{$item['old_ss']}</span> → <strong>{$item['new_ss']}</strong> ";

                if ($ssChange > 0) {
                    $message .= "<span class='badge bg-success'>↑{$ssChange}</span>";
                } elseif ($ssChange < 0) {
                    $message .= "<span class='badge bg-danger'>↓" . abs($ssChange) . "</span>";
                }

                $message .= "</td>";
                $message .= "<td><span class='text-muted'>{$item['old_rop']}</span> → <strong>{$item['new_rop']}</strong> ";

                if ($ropChange > 0) {
                    $message .= "<span class='badge bg-success'>↑{$ropChange}</span>";
                } elseif ($ropChange < 0) {
                    $message .= "<span class='badge bg-danger'>↓" . abs($ropChange) . "</span>";
                }

                $message .= "</td>";
                $message .= "<td><strong>{$item['avg_sales']}</strong> pcs/hari</td>";
                $message .= "<td><small>{$item['active_days']} hari aktif<br><span class='text-muted'>({$firstDate} - {$lastDate})</span></small></td>";
                $message .= "</tr>";
            }

            $message .= "</tbody></table>";
            $message .= "</div>";

            if (count($results['updated']) > 15) {
                $message .= "<p class='mt-2 mb-0'><em>... dan " . (count($results['updated']) - 15) . " produk lainnya</em></p>";
            }
            $message .= "</div>";
        }

        if (count($results['failed']) > 0) {
            $message .= "<div class='alert alert-warning mt-3'>";
            $message .= "<h5 class='alert-heading'>⚠️ Gagal Update " . count($results['failed']) . " Produk</h5>";
            $message .= "<hr>";

            // Group by reason
            $groupedByReason = [];
            foreach ($results['failed'] as $item) {
                $reason = $item['reason'];
                if (!isset($groupedByReason[$reason])) {
                    $groupedByReason[$reason] = [];
                }
                $groupedByReason[$reason][] = $item;
            }

            foreach ($groupedByReason as $reason => $items) {
                $message .= "<div class='mb-2'>";
                $message .= "<strong class='text-danger'>{$reason}</strong> (" . count($items) . " produk):";
                $message .= "<ul class='mb-0'>";

                foreach (array_slice($items, 0, 8) as $item) {
                    $message .= "<li>{$item['nama']}";
                    if ($item['active_days'] > 0) {
                        $message .= " <span class='badge bg-secondary'>{$item['active_days']} hari aktif</span>";
                    }
                    $message .= "</li>";
                }

                if (count($items) > 8) {
                    $message .= "<li><em>... dan " . (count($items) - 8) . " produk lainnya</em></li>";
                }

                $message .= "</ul>";
                $message .= "</div>";
            }

            $message .= "<hr>";
            $message .= "<p class='mb-0'><strong>💡 Solusi:</strong></p>";
            $message .= "<ul class='mb-0'>";
            $message .= "<li>Produk memerlukan minimal <strong>7 hari aktif penjualan</strong></li>";
            $message .= "<li>Sistem menggunakan <strong>SEMUA data penjualan</strong> yang ada di database</li>";
            $message .= "<li>Data diambil dari tabel <code>detail_pos</code></li>";
            $message .= "</ul>";
            $message .= "</div>";
        }

        if (count($results['skipped']) > 0) {
            $message .= "<div class='alert alert-secondary mt-3'>";
            $message .= "<h6>⏭️ Dilewati: " . count($results['skipped']) . " produk</h6>";
            $message .= "<p class='mb-0'><small>Produk yang belum pernah terjual: ";
            $message .= implode(', ', array_slice($results['skipped'], 0, 15));

            if (count($results['skipped']) > 15) {
                $message .= " <em>... dan " . (count($results['skipped']) - 15) . " lainnya</em>";
            }

            $message .= "</small></p>";
            $message .= "</div>";
        }

        // Debug info
        $message .= "<div class='alert alert-info mt-3 mb-0'>";
        $message .= "<small>";
        $message .= "<strong>ℹ️ Info Sistem:</strong><br>";
        $message .= "• Total produk di database: <strong>{$products->count()}</strong><br>";
        $message .= "• Total transaksi penjualan: <strong>{$totalSalesRecords}</strong><br>";
        $message .= "• Periode data: <strong>SEMUA data yang tersedia</strong> (tidak dibatasi waktu)<br>";
        $message .= "• Log lengkap tersimpan di: <code>storage/logs/laravel.log</code>";
        $message .= "</small></div>";

        return back()->with('success', $message);
    }

    /**
     * Get recommendation untuk 1 produk (AJAX)
     */
    public function getAutoRecommendation($id)
    {
        $product = Product::findOrFail($id);
        $result = $this->calculateInventoryMetrics($id);

        if ($result['success']) {
            $result['current_values'] = [
                'safety_stock' => $product->safety_stock,
                'rop' => $product->rop,
                'avg_daily_usage' => $product->avg_daily_usage,
                'max_daily_usage' => $product->max_daily_usage,
            ];

            $result['comparison'] = [
                'ss_change' => $result['safety_stock'] - $product->safety_stock,
                'rop_change' => $result['reorder_point'] - $product->rop,
            ];
        }

        return response()->json($result);
    }

    /**
     * Apply recommendation untuk 1 produk
     */
    public function applyAutoRecommendation(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $result = $this->calculateInventoryMetrics($id);

        if (!$result['success']) {
            return back()->with('error', '❌ Gagal: ' . ($result['message'] ?? 'Error tidak diketahui'));
        }

        $oldSS = $product->safety_stock;
        $oldROP = $product->rop;

        $product->update([
            'safety_stock' => $result['safety_stock'],
            'rop' => $result['reorder_point'],
            'avg_daily_usage' => $result['avg_daily_sales'],
            'max_daily_usage' => $result['max_daily_sales'],
        ]);

        $product->updateStockStatus();

        $firstDate = date('d/m/Y', strtotime($result['first_sale']));
        $lastDate = date('d/m/Y', strtotime($result['last_sale']));

        $message = "<div class='alert alert-success'>";
        $message .= "<h5>✅ Update Otomatis Berhasil!</h5>";
        $message .= "<hr>";
        $message .= "<table class='table table-sm table-bordered mb-0'>";
        $message .= "<tr><th width='200'>Parameter</th><th>Nilai</th></tr>";
        $message .= "<tr><td>Safety Stock</td><td><span class='text-muted'>{$oldSS}</span> → <strong>{$result['safety_stock']}</strong></td></tr>";
        $message .= "<tr><td>ROP</td><td><span class='text-muted'>{$oldROP}</span> → <strong>{$result['reorder_point']}</strong></td></tr>";
        $message .= "<tr><td>Avg Daily Sales</td><td><strong>{$result['avg_daily_sales']} pcs</strong></td></tr>";
        $message .= "<tr><td>Max Daily Sales</td><td><strong>{$result['max_daily_sales']} pcs</strong></td></tr>";
        $message .= "<tr><td>Min Daily Sales</td><td><strong>{$result['min_daily_sales']} pcs</strong></td></tr>";
        $message .= "<tr><td>Total Terjual</td><td><strong>{$result['total_sold']} pcs</strong></td></tr>";
        $message .= "<tr><td>Hari Aktif Penjualan</td><td><strong>{$result['active_days']} hari</strong></td></tr>";
        $message .= "<tr><td>Periode Data</td><td><strong>{$firstDate}</strong> s/d <strong>{$lastDate}</strong></td></tr>";
        $message .= "<tr><td>Demand Frequency</td><td><strong>{$result['active_ratio']}%</strong></td></tr>";
        $message .= "</table>";
        $message .= "</div>";

        return back()->with('success', $message);
    }
}