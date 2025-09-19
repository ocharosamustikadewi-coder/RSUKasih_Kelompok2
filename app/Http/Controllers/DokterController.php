<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;

class DokterController extends Controller
{
    // Tampilkan halaman dokter + pencarian
    public function index(Request $request)
{
    $keyword = $request->q ?? '';

    $dokters = Dokter::when($keyword, function ($query) use ($keyword) {
        return $query->where('nama', 'like', "%$keyword%")
                     ->orWhere('spesialis', 'like', "%$keyword%");
    })->get();

    return view('dokter', compact('dokters', 'keyword'));
}
}