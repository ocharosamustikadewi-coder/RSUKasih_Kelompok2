<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konsultasi;

class KonsultasiController extends Controller
{
    // Tampilkan form konsultasi
    public function create()
    {
        return view('konsultasi');
    }

    // Simpan data ke database
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_kunjungan' => 'required|date',
            'poli' => 'required|string|max:100',
            'nama_dokter' => 'required|string|max:100',
            'waktu_temu' => 'required|string|max:100',
            'jenis_pembayaran' => 'required|string|max:100',
        ]);

        Konsultasi::create($request->all());

        return redirect()->route('konsultasi.create')
                         ->with('success', 'Pendaftaran konsultasi berhasil!');
    }
}
