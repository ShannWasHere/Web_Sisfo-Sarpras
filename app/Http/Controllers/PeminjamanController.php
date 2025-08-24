<?php
namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['barang', 'user'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function userPeminjaman()
    {
        $peminjaman = Peminjaman::with('barang.kategori')
            ->where('peminjam', Auth::user()->name)
            ->whereDoesntHave('pengembalian')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $peminjaman
        ]);
    }

    public function riwayatPeminjaman()
    {
        $peminjaman = Peminjaman::with(['barang.kategori', 'pengembalian'])
            ->where('peminjam', Auth::user()->name)
            ->whereHas('pengembalian')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $peminjaman
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
        'peminjam' => 'required|string',
        'barang_id' => 'required|exists:barangs,id',
        'jumlah' => 'required|integer|min:1',
        'tanggal_pinjam' => 'required|date',
    ]);

    $barang = Barang::findOrFail($request->barang_id);

        // Cek stok tersedia
        if ($request->jumlah > $barang->stok) {
            return response()->json([
                'status' => 422,
                'message' => 'Jumlah melebihi stok yang tersedia. Stok saat ini: ' . $barang->stok
            ], 422);
        }

        // Set peminjam as authenticated user's name for mobile app
        if (!$request->has('peminjam')) {
            $request->merge(['peminjam' => Auth::user()->name]);
        }

    // ✅ Kurangi stok
    $barang->stok -= $request->jumlah;
    $barang->save();

    // ✅ Simpan peminjaman
    $peminjaman = Peminjaman::create([
        'barang_id' => $request->barang_id,
        'peminjam' => $request->peminjam,
        'jumlah' => $request->jumlah,
        'tanggal_pinjam' => $request->tanggal_pinjam,
    ]);

    return response()->json([
        'message' => 'Peminjaman berhasil dicatat',
        'data' => $peminjaman
    ], 201);
}

    public function show($id)
    {
        return Peminjaman::with('barang')->findOrFail($id);
    }

    public function destroy($id)
    {
        Peminjaman::destroy($id);
        return response()->json(['message' => 'Peminjaman dihapus']);
    }
}
