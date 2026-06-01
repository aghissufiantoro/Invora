<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\AlamatPengiriman;
use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Product;
use App\Notifications\PesananBaruNotification;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

// ============================================================
// CONTROLLER KERANJANG (Pembeli)
// ============================================================
class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        $total = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);

        return view('pembeli.keranjang.index', compact('keranjang', 'total'));
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $produk = Product::findOrFail($request->product_id);

        // Cek stok
        if ($produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $produk->stok);
        }

        Keranjang::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $request->product_id],
            ['jumlah' => DB::raw("jumlah + {$request->jumlah}")]
        );

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        $this->authorize('update', $keranjang);
        $request->validate(['jumlah' => 'required|integer|min:1']);

        if ($keranjang->produk->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $keranjang->update(['jumlah' => $request->jumlah]);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function hapus(Keranjang $keranjang)
    {
        $this->authorize('delete', $keranjang);
        $keranjang->delete();
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}


// ============================================================
// CONTROLLER CHECKOUT & PESANAN (Pembeli)
// ============================================================
class PesananController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    // Halaman checkout
    public function checkout()
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()->route('pembeli.keranjang')->with('error', 'Keranjang masih kosong.');
        }

        $alamat = AlamatPengiriman::where('user_id', auth()->id())
            ->orderByDesc('is_default')
            ->get();

        $subtotal = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);

        return view('pembeli.checkout.index', compact('keranjang', 'alamat', 'subtotal'));
    }

    // Proses checkout
    public function prosesCheckout(Request $request)
    {
        $request->validate([
            'jenis_pengiriman' => 'required|in:ambil_di_toko,pesan_antar',
            'alamat_id' => 'required_if:jenis_pengiriman,pesan_antar|nullable|exists:alamat_pengiriman,id',
            'metode_bayar' => 'required|in:midtrans,xendit,cod',
            'catatan_pembeli' => 'nullable|string|max:500',
        ]);

        $keranjang = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        if ($keranjang->isEmpty()) {
            return back()->with('error', 'Keranjang kosong.');
        }

        // Validasi stok sebelum checkout
        foreach ($keranjang as $item) {
            if ($item->produk->stok < $item->jumlah) {
                return back()->with('error', "Stok {$item->produk->nama} tidak mencukupi (tersisa {$item->produk->stok}).");
            }
        }

        DB::beginTransaction();
        try {
            $subtotal = $keranjang->sum(fn($k) => $k->produk->harga * $k->jumlah);
            $ongkosKirim = $request->jenis_pengiriman === 'pesan_antar' ? 5000 : 0;
            $total = $subtotal + $ongkosKirim;

            // Ambil alamat jika pesan antar
            $alamat = null;
            $snapshotAlamat = null;
            if ($request->jenis_pengiriman === 'pesan_antar' && $request->alamat_id) {
                $alamat = AlamatPengiriman::findOrFail($request->alamat_id);
                $snapshotAlamat = $alamat->toSnapshotArray();
            }

            // Buat pesanan
            $pesanan = Pesanan::create([
                'kode_pesanan' => Pesanan::generateKode(),
                'user_id' => auth()->id(),
                'jenis_pengiriman' => $request->jenis_pengiriman,
                'alamat_id' => $request->alamat_id,
                'snapshot_alamat' => $snapshotAlamat,
                'status' => 'menunggu_pembayaran',
                'metode_bayar' => $request->metode_bayar,
                'status_bayar' => 'belum_bayar',
                'subtotal' => $subtotal,
                'ongkos_kirim' => $ongkosKirim,
                'total' => $total,
                'catatan_pembeli' => $request->catatan_pembeli,
            ]);

            // Simpan detail produk & kurangi stok
            foreach ($keranjang as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'product_id' => $item->product_id,
                    'nama_produk' => $item->produk->nama,
                    'harga_satuan' => $item->produk->harga,
                    'jumlah' => $item->jumlah,
                    'subtotal' => $item->produk->harga * $item->jumlah,
                ]);

                // Kurangi stok
                $item->produk->decrement('stok', $item->jumlah);
            }

            // Kosongkan keranjang
            Keranjang::where('user_id', auth()->id())->delete();

            // Catat riwayat status
            $pesanan->riwayatStatus()->create([
                'diubah_oleh' => auth()->id(),
                'status_lama' => null,
                'status_baru' => 'menunggu_pembayaran',
                'keterangan' => 'Pesanan dibuat oleh pembeli',
            ]);

            DB::commit();

            // Kirim notifikasi ke owner/kasir
            $this->kirimNotifikasiKeAdmin($pesanan);

            // Proses payment jika bukan COD
            if (in_array($request->metode_bayar, ['midtrans', 'xendit'])) {
                $paymentData = $this->paymentService->createPayment($pesanan);
                return redirect($paymentData['payment_url']);
            }

            return redirect()->route('pembeli.pesanan.show', $pesanan)
                ->with('success', 'Pesanan berhasil dibuat! Kode: ' . $pesanan->kode_pesanan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $pesanan = Pesanan::with(['detail.produk'])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pembeli.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $this->authorize('view', $pesanan);
        $pesanan->load(['detail.produk', 'alamat', 'riwayatStatus.diubahOleh']);
        return view('pembeli.pesanan.show', compact('pesanan'));
    }

    public function batalkan(Request $request, Pesanan $pesanan)
    {
        $this->authorize('update', $pesanan);

        if (!in_array($pesanan->status, ['menunggu_pembayaran', 'dibayar'])) {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan pada status ini.');
        }

        $request->validate(['alasan_batal' => 'required|string|min:5']);

        DB::beginTransaction();
        try {
            // Kembalikan stok
            foreach ($pesanan->detail as $detail) {
                Product::where('id', $detail->product_id)->increment('stok', $detail->jumlah);
            }

            $pesanan->ubahStatus('dibatalkan', auth()->id(), $request->alasan_batal);
            $pesanan->update(['alasan_batal' => $request->alasan_batal]);

            DB::commit();
            return back()->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }

    // private function kirimNotifikasiKeAdmin(Pesanan $pesanan): void
    // {
    //     $admins = \App\Models\User::whereIn('role', ['owner', 'karyawan'])->get();
    //     foreach ($admins as $admin) {
    //         $admin->notify(new PesananBaruNotification($pesanan));
    //     }
    // }


    private function kirimNotifikasiKeAdmin(Pesanan $pesanan): void
    {
        $admins = \App\Models\User::whereIn('role', ['owner', 'karyawan'])->get();

        $notificationService = app(NotificationService::class);

        foreach ($admins as $admin) {

            $notification = [
                'id' => uniqid('notif_'),
                'type' => 'pesanan_baru',
                'title' => '🛒 Pesanan Baru',
                'message' => "Pesanan baru dari {$pesanan->nama_pelanggan}",
                'severity' => 'info',
                'icon' => '🛒',
                'badge_color' => 'bg-blue-500',
                'is_read' => false,
                'created_at' => now()->toDateTimeString(),
                'user_id' => $admin->id,
                'pesanan_id' => $pesanan->id,
            ];

            // Ambil notif lama
            $notifications = $notificationService->getAllNotifications();

            // Tambahkan notif baru
            $notifications[] = $notification;

            // Simpan ke cache
            \Illuminate\Support\Facades\Cache::put(
                'stock_notifications',
                $notifications,
                86400
            );
        }
    }
}


// ============================================================
// CONTROLLER ALAMAT (Pembeli)
// ============================================================
class AlamatController extends Controller
{
    public function index()
    {
        $alamat = AlamatPengiriman::where('user_id', auth()->id())->get();
        return view('pembeli.alamat.index', compact('alamat'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:50',
            'nama_penerima' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat_lengkap' => 'required|string',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'required|string|max:100',
            'provinsi' => 'required|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'is_default' => 'boolean',
        ]);

        $data['user_id'] = auth()->id();

        if (!empty($data['is_default'])) {
            // Hapus is_default dari alamat lain milik user ini
            AlamatPengiriman::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        AlamatPengiriman::create($data);

        return back()->with('success', 'Alamat berhasil disimpan.');
    }

    public function update(Request $request, AlamatPengiriman $alamat)
    {
        $this->authorize('update', $alamat);

        $data = $request->validate([
            'label' => 'required|string|max:50',
            'nama_penerima' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat_lengkap' => 'required|string',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'required|string|max:100',
            'provinsi' => 'required|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
            'is_default' => 'boolean',
        ]);

        if (!empty($data['is_default'])) {
            AlamatPengiriman::where('user_id', auth()->id())->update(['is_default' => false]);
        }

        $alamat->update($data);
        return back()->with('success', 'Alamat diperbarui.');
    }

    public function destroy(AlamatPengiriman $alamat)
    {
        $this->authorize('delete', $alamat);
        $alamat->delete();
        return back()->with('success', 'Alamat dihapus.');
    }
}