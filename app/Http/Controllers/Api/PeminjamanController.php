<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        return response()->json(Peminjaman::with('barang')->where('peminjam', Auth::user()->name)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        if ($barang->stok < 1) {
        return response()->json(['message' => 'Stok barang habis'], 422);
    }

        $peminjaman = Peminjaman::create([
            'barang_id' => $request->barang_id,
            'peminjam' => Auth::user()->name,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'Menunggu',
        ]);

        return response()->json(['message' => 'Permintaan peminjaman dikirim', 'data' => $peminjaman]);
    }
}
