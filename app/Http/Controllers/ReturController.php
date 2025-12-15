<?php

namespace App\Http\Controllers;

use App\Models\Retur;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturController extends Controller
{
    public function index()
    {
        $returs = Retur::with('product', 'user')->latest()->get();
        $products = Product::all();
        return view('retur.index', compact('returs', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|string|max:255',
        ]);

        Retur::create([
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'user_id' => Auth::id(),
            'status' => 'menunggu',
        ]);

        return redirect()->back()->with('success', 'Pengajuan retur berhasil dikirim, menunggu persetujuan owner.');
    }

    public function approve(Retur $retur)
    {
        $retur->update(['status' => 'disetujui']);
        return redirect()->back()->with('success', 'Retur disetujui.');
    }

    public function reject(Retur $retur)
    {
        $retur->update(['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Retur ditolak.');
    }
}
