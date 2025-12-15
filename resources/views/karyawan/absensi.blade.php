@extends('layouts.app')

@section('content')
<div class="container mx-auto">

    <h1 class="text-2xl font-bold mb-4">Absensi Karyawan</h1>

    <form action="{{ route('karyawan.absen.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold">Shift</label>
            <select name="shift" class="border p-2 rounded w-48" required>
                <option value="pagi">Shift Pagi</option>
                <option value="malam">Shift Malam</option>
            </select>
        </div>

        <table class="table-auto w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2">Nama</th>
                    <th class="border px-4 py-2">Hadir?</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($karyawans as $k)
                <tr>
                    <td class="border px-4 py-2">{{ $k->nama }}</td>
                    <td class="border px-4 py-2 text-center">
                        <input type="checkbox" name="hadir[]" value="{{ $k->id }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
            Simpan Absensi
        </button>
    </form>

</div>
@endsection
