<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with(['peminjaman', 'user'])->get();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function show($id)
    {
        $pengembalian = Pengembalian::with('peminjaman.barang')->findOrFail($id);
        return response()->json([
            'status' => 200,
            'data' => $pengembalian
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'tanggal_kembali' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Buat data pengembalian
        $pengembalian = Pengembalian::create([
            'peminjaman_id' => $request->peminjaman_id,
            'tanggal_kembali' => $request->tanggal_kembali,
            'keterangan' => $request->keterangan,
        ]);

        // Tambahkan stok kembali ke barang
        $peminjaman = $pengembalian->peminjaman;
        $barang = $peminjaman->barang;

        if ($peminjaman->status === 'dikembalikan') {
            return response()->json([
                'status' => 422,
                'message' => 'Peminjaman ini sudah dikembalikan'
            ], 422);
        }

        $barang->stok += $peminjaman->jumlah;
        $barang->save();

        return response()->json([
            'message' => 'Pengembalian berhasil dicatat dan stok dikembalikan.',
            'data' => $pengembalian
        ], 201);
    }

    public function destroy($id)
    {
        Pengembalian::destroy($id);
        return response()->json(['message' => 'Pengembalian dihapus']);
    }
}
