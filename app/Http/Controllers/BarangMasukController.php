<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Owner/Admin bisa lihat semua, Karyawan hanya lihat miliknya
        if ($user->role === 'owner' || $user->role === 'admin') {
            $barangMasuk = BarangMasuk::with('product', 'user')->latest()->paginate(10);
        } else {
            $barangMasuk = BarangMasuk::with('product', 'user')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        $products = Product::all();
        return view('barang_masuk.index', [
            'barangMasuks' => $barangMasuk,
            'products' => $products
        ]);
    }

    public function create()
    {
        $products = Product::all();
        return view('barang_masuk.create', compact('products'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Validasi dasar
        $rules = [
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ];

        // Harga wajib untuk owner/admin
        if ($user->role !== 'karyawan') {
            $rules['harga_beli'] = 'required|numeric|min:0';
        }

        $validated = $request->validate($rules, [
            'product_id.required' => 'Nama barang wajib dipilih',
            'product_id.exists' => 'Barang tidak ditemukan',
            'jumlah.required' => 'Jumlah barang wajib diisi',
            'jumlah.min' => 'Jumlah minimal 1',
            'harga_beli.required' => 'Harga beli wajib diisi',
            'harga_beli.min' => 'Harga tidak boleh negatif',
        ]);

        $product = Product::find($request->product_id);

        // Tentukan status otomatis berdasarkan role
        $status = ($user->role === 'owner') ? 'verified' : 'pending';

        // Untuk karyawan, gunakan harga_beli terakhir dari product
        $harga_beli = ($user->role === 'karyawan')
            ? $product->harga_beli
            : $request->harga_beli;

        // Jika owner langsung tambah stok DAN update harga_beli product
        if ($status === 'verified') {
            $product->stok += $request->jumlah;
            $product->harga_beli = $harga_beli; // Update harga beli terakhir
            $product->save();
        }

        BarangMasuk::create([
            'product_id' => $request->product_id,
            'user_id' => $user->id,
            'jumlah' => $request->jumlah,
            'harga_beli' => $harga_beli,
            'keterangan' => $request->keterangan,
            'status' => $status,
        ]);

        // Message berbeda untuk karyawan dan non-karyawan
        if ($user->role === 'karyawan') {
            $message = 'Data barang masuk berhasil ditambahkan. Menunggu owner untuk verifikasi.';
        } else if ($user->role === 'owner') {
            $message = 'Barang masuk berhasil ditambahkan dan stok telah diperbarui.';
        } else {
            $message = 'Barang masuk berhasil ditambahkan. Menunggu verifikasi owner.';
        }

        return redirect()->route('barang_masuk.index')->with('success', $message);
    }

    public function edit($id)
    {
        $user = Auth::user();
        $barangMasuk = BarangMasuk::findOrFail($id);

        // Cek akses edit
        if ($user->role === 'karyawan') {
            if ($barangMasuk->user_id !== $user->id || $barangMasuk->status === 'verified') {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit data ini.');
            }
        }

        $products = Product::all();
        return view('barang_masuk.edit', compact('barangMasuk', 'products'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $barangMasuk = BarangMasuk::findOrFail($id);

        // Cek akses edit
        if ($user->role === 'karyawan') {
            if ($barangMasuk->user_id !== $user->id || $barangMasuk->status === 'verified') {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit data ini.');
            }
        }

        // Validasi berbeda untuk karyawan dan non-karyawan
        $rules = [
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ];

        // Harga wajib untuk owner/admin
        if ($user->role !== 'karyawan') {
            $rules['harga_beli'] = 'required|numeric|min:0';
        }

        $validated = $request->validate($rules, [
            'product_id.required' => 'Nama barang wajib dipilih',
            'product_id.exists' => 'Barang tidak ditemukan',
            'jumlah.required' => 'Jumlah barang wajib diisi',
            'jumlah.min' => 'Jumlah minimal 1',
            'harga_beli.required' => 'Harga beli wajib diisi',
            'harga_beli.min' => 'Harga tidak boleh negatif',
        ]);

        // Jika sudah verified, update stok dulu (kembalikan stok lama)
        if ($barangMasuk->status === 'verified') {
            $oldProduct = $barangMasuk->product;
            $oldProduct->stok -= $barangMasuk->jumlah;
            $oldProduct->save();
        }

        // Update data barang masuk
        $barangMasuk->product_id = $request->product_id;
        $barangMasuk->jumlah = $request->jumlah;
        $barangMasuk->keterangan = $request->keterangan;

        // Update harga hanya jika bukan karyawan
        if ($user->role !== 'karyawan') {
            $barangMasuk->harga_beli = $request->harga_beli;
        }

        $barangMasuk->save();

        // Jika sudah verified, tambah stok baru DAN update harga_beli
        if ($barangMasuk->status === 'verified') {
            $newProduct = Product::find($request->product_id);
            $newProduct->stok += $request->jumlah;
            if ($user->role !== 'karyawan') {
                $newProduct->harga_beli = $request->harga_beli;
            }
            $newProduct->save();
        }

        return redirect()->route('barang_masuk.index')->with('success', 'Data barang masuk berhasil diperbarui.');
    }

    public function verify($id)
    {
        $user = Auth::user();

        if ($user->role !== 'owner') {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk melakukan verifikasi.');
        }

        try {
            DB::transaction(function () use ($id) {
                $barangMasuk = BarangMasuk::findOrFail($id);

                if ($barangMasuk->status === 'verified') {
                    throw new \Exception('Barang masuk ini sudah terverifikasi.');
                }

                // VALIDASI: Harga beli harus sudah diisi
                if (!$barangMasuk->hasPrice()) {
                    throw new \Exception('Harga beli harus diisi terlebih dahulu sebelum verifikasi.');
                }

                $product = $barangMasuk->product;

                // Update stok DAN harga_beli
                $product->stok += $barangMasuk->jumlah;
                $product->harga_beli = $barangMasuk->harga_beli;
                $product->save();

                // Update status (ini akan trigger observer)
                $barangMasuk->status = 'verified';
                $barangMasuk->save();
            });

            return redirect()->back()->with('success', 'Barang masuk telah diverifikasi, stok dan harga beli diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal verifikasi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();

        // Hanya owner yang bisa hapus
        if ($user->role !== 'owner') {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus data.');
        }

        $data = BarangMasuk::findOrFail($id);

        // Jika sudah verified, kurangi stok
        if ($data->status === 'verified') {
            $product = $data->product;
            $product->stok -= $data->jumlah;
            $product->save();
        }

        $data->delete();

        return redirect()->back()->with('success', 'Data barang masuk berhasil dihapus.');
    }

    /**
     * Update harga beli sebelum verifikasi (khusus owner)
     */
    public function updateHarga(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->role !== 'owner') {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengubah harga.');
        }

        $request->validate([
            'harga_beli' => 'required|numeric|min:0',
        ], [
            'harga_beli.required' => 'Harga beli wajib diisi',
            'harga_beli.min' => 'Harga tidak boleh negatif',
        ]);

        $barangMasuk = BarangMasuk::findOrFail($id);

        if ($barangMasuk->status === 'verified') {
            return redirect()->back()->with('error', 'Tidak dapat mengubah harga barang yang sudah diverifikasi.');
        }

        $barangMasuk->harga_beli = $request->harga_beli;
        $barangMasuk->save();

        return redirect()->back()->with('success', 'Harga beli berhasil diperbarui.');
    }

    public function __construct()
    {
        $this->middleware('auth');
    }

}