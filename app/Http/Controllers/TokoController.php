<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Kategori;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        // ── Kategori (tabel `kategoris`, kolom: id, nama)
        $kategoris = Kategori::orderBy('nama')->get();

        // ── Produk utama dengan filter & pagination
        // Tabel `products` invora_db TIDAK punya kolom status/foto
        // Kolom ada: id, nama, kategori_id, harga, harga_beli, stok, stock_status, safety_stock, dst
        $query = Product::with('kategori')
            ->orderBy('nama');

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Filter pencarian nama produk
        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        $products = $query->paginate(12)->withQueryString();

        // ── 3 Produk unggulan untuk hero (yang stoknya ada)
        $produkUnggulan = Product::where('stok', '>', 0)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        // ── Statistik hero
        $stats = [
            'total_produk' => Product::count(),
            'total_pembeli' => User::where('role', 'pembeli')->count(),
            'total_pesanan' => Pesanan::where('status', 'selesai')->count(),
        ];

        // ── Jumlah item keranjang untuk badge navbar
        $jumlahKeranjang = 0;
        if (auth()->check() && auth()->user()->role === 'pembeli') {
            $jumlahKeranjang = Keranjang::where('user_id', auth()->id())->sum('jumlah');
        }

        return view('landing_page.index', compact(
            'products',
            'kategoris',
            'produkUnggulan',
            'stats',
            'jumlahKeranjang'
        ));
    }
}