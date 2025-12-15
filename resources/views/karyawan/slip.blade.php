@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Slip Gaji Karyawan</h1>

        <div class="bg-white border rounded-lg p-6 shadow">
            <p><strong>Nama:</strong> {{ $karyawan->nama }}</p>
            <p><strong>Alamat:</strong> {{ $karyawan->alamat }}</p>
            <p><strong>No HP:</strong> {{ $karyawan->no_hp }}</p>
            <hr class="my-3">
            <p><strong>Kehadiran:</strong> {{ $karyawan->kehadiran }} hari</p>
            <p><strong>Gaji per Hari:</strong> Rp{{ number_format($karyawan->gaji, 0, ',', '.') }}</p>
            <p><strong>Total Gaji:</strong> Rp{{ number_format($totalGaji, 0, ',', '.') }}</p>
        </div>

        <div class="mt-4">
            <a href="{{ route('karyawan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </div>
        <a href="{{ route('karyawan.slip.pdf', $karyawan->id) }}" class="btn btn-danger">
            Download PDF
        </a>

    </div>
@endsection
