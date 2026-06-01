<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// ============================================================
// CONTROLLER PESANAN (Owner / Karyawan / Kasir)
// ============================================================
class PesananAdminController extends Controller
{
    // Daftar semua pesanan online
    public function index(Request $request)
    {
        $query = Pesanan::with(['user', 'detail'])
            ->orderByDesc('created_at');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_pesanan', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        $pesanan = $query->paginate(15)->withQueryString();

        // Ringkasan untuk dashboard
        $ringkasan = [
            'baru' => Pesanan::whereIn('status', ['menunggu_pembayaran', 'dibayar'])->count(),
            'diproses' => Pesanan::where('status', 'diproses')->count(),
            'dikirim' => Pesanan::where('status', 'dikirim')->count(),
            'selesai' => Pesanan::where('status', 'selesai')->count(),
        ];

        return view('admin.pesanan.index', compact('pesanan', 'ringkasan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'detail.produk', 'alamat', 'riwayatStatus.diubahOleh', 'diprosesoleh']);
        return view('admin.pesanan.show', compact('pesanan'));
    }

    // Konfirmasi pesanan (status: dibayar → diproses)
    public function konfirmasi(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'dibayar') {
            return back()->with('error', 'Pesanan harus dalam status "Sudah Dibayar" untuk dikonfirmasi.');
        }

        $pesanan->update(['diproses_oleh' => auth()->id()]);
        $pesanan->ubahStatus('diproses', auth()->id(), 'Pesanan dikonfirmasi dan sedang diproses.');

        return back()->with('success', 'Pesanan dikonfirmasi dan sedang diproses.');
    }

    // Kirim pesanan (status: diproses → dikirim)
    public function kirim(Request $request, Pesanan $pesanan)
    {
        $request->validate(['catatan_toko' => 'nullable|string|max:500']);

        if ($pesanan->status !== 'diproses') {
            return back()->with('error', 'Pesanan harus berstatus "Diproses" untuk dikirim.');
        }

        if ($pesanan->jenis_pengiriman === 'ambil_di_toko') {
            return back()->with('error', 'Pesanan jenis "Ambil di Toko" tidak perlu dikirim.');
        }

        $pesanan->update(['catatan_toko' => $request->catatan_toko]);
        $pesanan->ubahStatus('dikirim', auth()->id(), 'Pesanan sedang dalam pengiriman.');

        return back()->with('success', 'Status pesanan diubah ke "Dikirim".');
    }

    // Selesaikan pesanan (status: dikirim/diproses → selesai)
    public function selesai(Pesanan $pesanan)
    {
        if (!in_array($pesanan->status, ['dikirim', 'diproses'])) {
            return back()->with('error', 'Status pesanan tidak valid untuk diselesaikan.');
        }

        $pesanan->ubahStatus('selesai', auth()->id(), 'Pesanan selesai.');
        return back()->with('success', 'Pesanan ditandai selesai.');
    }

    // Batalkan pesanan oleh admin
    public function batalkan(Request $request, Pesanan $pesanan)
    {
        $request->validate(['alasan_batal' => 'required|string|min:5']);

        if (in_array($pesanan->status, ['selesai', 'dibatalkan'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        DB::beginTransaction();
        try {
            // Kembalikan stok
            foreach ($pesanan->detail as $detail) {
                Product::where('id', $detail->product_id)->increment('stok', $detail->jumlah);
            }

            $pesanan->update(['alasan_batal' => $request->alasan_batal]);
            $pesanan->ubahStatus('dibatalkan', auth()->id(), 'Dibatalkan oleh admin: ' . $request->alasan_batal);

            DB::commit();
            return back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan: ' . $e->getMessage());
        }
    }

    // Konfirmasi pembayaran manual (untuk transfer/COD)
    public function konfirmasiBayar(Pesanan $pesanan)
    {
        if ($pesanan->status_bayar === 'sudah_bayar') {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi.');
        }

        $pesanan->update([
            'status_bayar' => 'sudah_bayar',
            'dibayar_pada' => now(),
            'status' => 'dibayar',
        ]);

        $pesanan->riwayatStatus()->create([
            'diubah_oleh' => auth()->id(),
            'status_lama' => $pesanan->getOriginal('status'),
            'status_baru' => 'dibayar',
            'keterangan' => 'Pembayaran dikonfirmasi secara manual oleh ' . auth()->user()->name,
        ]);

        return back()->with('success', 'Pembayaran dikonfirmasi.');
    }
}