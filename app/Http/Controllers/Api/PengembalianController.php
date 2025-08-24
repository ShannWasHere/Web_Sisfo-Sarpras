<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    public function index()
    {
        return response()->json(Pengembalian::with('peminjaman.barang')->whereHas('peminjaman', function($query) {
            $query->where('peminjam', Auth::user()->name);
        })->get());
    }

    public function store(Request $request)
{
    $user = Auth::user();

    if (!$user) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    $request->validate([
        'peminjaman_id' => 'required|exists:peminjamans,id',
        'tanggal_kembali' => 'required|date',
    ]);

    $peminjaman = Peminjaman::where('id', $request->peminjaman_id)
        ->where('peminjam', $user->name)
        ->where('status', 'Disetujui')
        ->firstOrFail();

    $peminjaman->barang->increment('stok');
    $peminjaman->update(['status' => 'Dikembalikan']);

    $pengembalian = Pengembalian::create([
        'peminjaman_id' => $peminjaman->id,
        'tanggal_kembali' => $request->tanggal_kembali,
    ]);

    return response()->json([
        'message' => 'Barang berhasil dikembalikan',
        'data' => $pengembalian,
    ]);
}

}