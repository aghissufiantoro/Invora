<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::all();
        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'nullable',
            'alamat' => 'nullable',
        ]);

        Karyawan::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Karyawan $karyawan)
    {
        return view('karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $request->validate([
            'nama' => 'required',
            'no_hp' => 'nullable',
            'alamat' => 'nullable',
        ]);

        $data = $request->only(['nama', 'no_hp', 'alamat']);

        $karyawan->update($data);

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }

    public function absensi()
    {
        $karyawans = Karyawan::all();
        return view('karyawan.absensi', compact('karyawans'));
    }

    public function absensiStore(Request $request)
    {
        $request->validate([
            'shift' => 'required',
            'hadir' => 'array'
        ]);

        $hadir = $request->hadir ?? [];

        // Semua karyawan
        $karyawans = Karyawan::all();

        foreach ($karyawans as $k) {

            if (in_array($k->id, $hadir)) {
                // Jika dicentang → tambah kehadiran
                $k->increment('kehadiran');
            }
        }

        return redirect()->route('karyawan.index')
            ->with('success', 'Absensi shift ' . $request->shift . ' berhasil disimpan.');
    }

    public function slipGaji($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $totalGaji = $karyawan->kehadiran * $karyawan->gaji;

        return view('karyawan.slip', compact('karyawan', 'totalGaji'));
    }

    public function show(Karyawan $karyawan)
    {
        return view('karyawan.show', compact('karyawan'));
    }

    public function slipPdf($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $totalGaji = $karyawan->kehadiran * $karyawan->gaji;

        // Render blade menjadi PDF menggunakan DOMPDF
        $pdf = Pdf::loadView('karyawan.slip_pdf', compact('karyawan', 'totalGaji'));

        return $pdf->download('slip-gaji-' . $karyawan->nama . '.pdf');
    }


}
