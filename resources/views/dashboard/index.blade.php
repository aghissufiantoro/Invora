@extends('layouts.app')

@section('content')
    <div class="p-6 space-y-6">

        @if (Auth::user()->role === 'owner')
            {{-- === BAGIAN 1: KPI UTAMA === --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Total Penjualan Hari Ini --}}
                <div class="bg-white p-5 rounded-lg shadow flex flex-col justify-between">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium">Total Penjualan Hari Ini</h3>
                        <p class="text-3xl font-bold text-green-600 mt-2">
                            Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}
                        </p>
                    </div>
                    <p class="text-xs mt-2 text-gray-500">
                        <span class="{{ $persentasePenjualan >= 0 ? 'text-green-500' : 'text-red-500' }}">
                            {{ $persentasePenjualan >= 0 ? '+' : '' }}{{ $persentasePenjualan }}%
                        </span> dibanding kemarin
                    </p>
                </div>

                {{-- Jumlah Transaksi --}}
                <div class="bg-white p-5 rounded-lg shadow flex flex-col justify-between">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium">Jumlah Transaksi</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $jumlahTransaksi }}</p>
                    </div>
                    <p class="text-xs mt-2 text-gray-500">
                        Rata-rata minggu lalu: {{ $rataTransaksiMingguan }}
                    </p>
                </div>

                {{-- Total Barang Terjual Hari Ini --}}
                <div class="bg-white p-5 rounded-lg shadow flex flex-col justify-between">
                    <div>
                        <h3 class="text-gray-500 text-sm font-medium">Total Barang Terjual Hari Ini</h3>
                        <p class="text-3xl font-bold text-orange-500 mt-2">{{ $totalBarangTerjual }}</p>
                    </div>
                    <p class="text-xs mt-2 text-gray-500">
                        <span class="{{ $persentaseBarangTerjual >= 0 ? 'text-green-500' : 'text-red-500' }}">
                            {{ $persentaseBarangTerjual >= 0 ? '+' : '' }}{{ $persentaseBarangTerjual }}%
                        </span> dibanding kemarin
                    </p>
                </div>
        @endif

        {{-- Item Stok Kritis --}}
        <div class="bg-white p-5 rounded-lg shadow flex flex-col justify-between">
            <div>
                <h3 class="text-gray-500 text-sm font-medium">Item Stok Kritis</h3>
                <p class="text-3xl font-bold text-red-600 mt-2">{{ $stokKritis }}</p>
            </div>
            <p class="text-xs mt-2 text-gray-500">Produk perlu segera di-restock</p>
        </div>
    </div>

    @if (Auth::user()->role === 'owner')
        {{-- === BAGIAN 2: GRAFIK PENJUALAN === --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Tren Penjualan --}}
            <div class="bg-white p-5 rounded-lg shadow">
                <h3 class="font-semibold mb-4 text-gray-700">Tren Penjualan Mingguan</h3>
                <canvas id="chartTrenPenjualan"></canvas>
            </div>

            {{-- Top 5 Produk Terlaris --}}
            <div class="bg-white p-5 rounded-lg shadow">
                <h3 class="font-semibold mb-4 text-gray-700">Top 5 Produk Terlaris</h3>
                <canvas id="chartTopProduk"></canvas>
            </div>
        </div>
        {{-- === BAGIAN 3: STATUS STOK === --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Status Stok Berdasarkan Kategori --}}
            <div class="bg-white p-5 rounded-lg shadow">
                <h3 class="font-semibold mb-4 text-gray-700">Status Stok Berdasarkan Kategori</h3>
                <canvas id="chartStatusStok"></canvas>
            </div>
    @endif
    {{-- Tabel Stok Kritis --}}
    <div class="bg-white p-5 rounded-lg shadow">
        <h3 class="font-semibold mb-4 text-gray-700">Detail Stok Kritis</h3>
        <table class="min-w-full text-sm text-left">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <th class="px-3 py-2">Nama Produk</th>
                    <th class="px-3 py-2">Sisa Stok</th>
                    <th class="px-3 py-2">Reorder Disarankan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detailStokKritis as $item)
                    <tr class="border-b">
                        <td class="px-3 py-2">{{ $item->nama }}</td>
                        <td class="px-3 py-2">{{ $item->stok }}</td>
                        <td class="px-3 py-2 text-red-500">{{ $item->reorder_qty }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-gray-500 py-3">Semua stok aman 🎉</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
    </div>

    {{-- === SCRIPTS (CHART.JS) === --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // === Tren Penjualan ===
        new Chart(document.getElementById('chartTrenPenjualan'), {
            type: 'line',
            data: {
                labels: {!! json_encode($labelsTrenPenjualan) !!},
                datasets: [{
                    label: 'Total Penjualan (Rp)',
                    data: {!! json_encode($dataTrenPenjualan) !!},
                    borderColor: 'rgb(75, 192, 192)',
                    fill: false,
                    tension: 0.3
                }]
            }
        });

        // === Top 5 Produk Terlaris ===
        new Chart(document.getElementById('chartTopProduk'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($labelsTopProduk) !!},
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: {!! json_encode($dataTopProduk) !!},
                    backgroundColor: 'rgb(54, 162, 235)'
                }]
            },
            options: {
                indexAxis: 'y'
            }
        });


        // === Status Stok Berdasarkan Kategori ===
        new Chart(document.getElementById('chartStatusStok'), {
            type: 'bar',
            data: {
                labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                datasets: [{
                    label: 'Jumlah Item',
                    data: {!! json_encode($dataStatusStok) !!},
                    backgroundColor: ['#22c55e', '#eab308', '#ef4444']
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
