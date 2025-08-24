<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class LaporanController extends Controller
{
    public function stok()
    {
        $stok = Barang::all(); // FIX: ganti stok::all() menjadi Barang::all()
        return view('laporan.stok', compact('stok'));
    }

    public function peminjaman()
    {
        $data = Peminjaman::with('barang')->get();
        return view('laporan.peminjaman', compact('data')); // jika ingin tampilkan view
        // return response()->json($data); // jika API
    }

    public function pengembalian()
    {
        $data = Pengembalian::with('peminjaman.barang')->get();
        return view('laporan.pengembalian', compact('data'));
        // return response()->json($data); // jika API
    }
}
