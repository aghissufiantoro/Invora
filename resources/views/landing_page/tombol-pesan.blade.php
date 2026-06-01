{{-- resources/views/components/tombol-pesan.blade.php --}}
{{--
    Komponen tombol "Tambah ke Keranjang" yang otomatis cek login.

    Pemakaian di halaman produk:
        <x-tombol-pesan :product="$produk" />

    Atau dengan class custom:
        <x-tombol-pesan :product="$produk" class="w-full" label="Beli Sekarang" />
--}}

@props(['product', 'label' => 'Tambah ke Keranjang', 'jumlah' => 1])

@auth
    {{-- Sudah login: langsung kirim form ke keranjang --}}
    <form action="{{ route('pembeli.keranjang.tambah') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="jumlah" value="{{ $jumlah }}">
        <button type="submit"
            {{ $attributes->merge([
                'class' => 'inline-flex items-center gap-2 px-4 py-2.5
                               rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-semibold
                               text-sm transition-colors duration-150 disabled:opacity-50
                               disabled:cursor-not-allowed',
            ]) }}
            @if (($product->stok ?? 0) <= 0) disabled @endif>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-4H5.4M7 13L5.4 5M7 13l-2.293
                             2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100
                             4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            @if (($product->stok ?? 0) <= 0)
                Stok Habis
            @else
                {{ $label }}
            @endif
        </button>
    </form>
@else
    {{-- Belum login: tampilkan tombol yang buka modal --}}
    <button type="button" onclick="bukaPesanLogin()"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center gap-2 px-4 py-2.5
                       rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-semibold
                       text-sm transition-colors duration-150',
        ]) }}>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-4H5.4M7 13L5.4 5M7 13l-2.293
                         2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100
                         4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        {{ $label }}
    </button>
@endauth
