<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\BarangRusak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangRusakController extends Controller
{
    public function index()
    {
        return view('barang_rusak.index', [
            'products' => Product::all(),
            'barangRusak' => BarangRusak::with(['produk', 'user'])->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoName = null;

        if ($request->hasFile('foto')) {
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/barang_rusak'), $fotoName);
        }

        BarangRusak::create([
            'produk_id' => $request->produk_id,
            'user_id' => Auth::id(),
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'foto' => $fotoName,
        ]);

        return back()->with('success', 'Pengajuan barang rusak berhasil dikirim.');
    }

    public function approve($id)
    {
        $rusak = BarangRusak::findOrFail($id);

        // Ambil produk terkait
        $produk = Product::findOrFail($rusak->produk_id);

        // Kurangi stok produk
        if ($produk->stok >= $rusak->jumlah) {
            $produk->stok -= $rusak->jumlah;
            $produk->save();
        } else {
            return back()->with('error', 'Stok produk tidak mencukupi untuk dikurangi.');
        }

        // Update status barang rusak
        $rusak->update(['status' => 'disetujui']);

        return back()->with('success', 'Barang rusak berhasil disetujui & stok diperbarui.');
    }


    public function reject($id)
    {
        $rusak = BarangRusak::findOrFail($id);
        $rusak->update(['status' => 'ditolak']);

        return back()->with('success', 'Barang rusak ditolak.');
    }

    public function destroy($id)
    {
        $rusak = BarangRusak::findOrFail($id);

        if ($rusak->foto && file_exists(public_path('uploads/barang_rusak/' . $rusak->foto))) {
            unlink(public_path('uploads/barang_rusak/' . $rusak->foto));
        }

        $rusak->delete();

        return back()->with('success', 'Data barang rusak berhasil dihapus.');
    }
}
