<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use App\Models\Barang;
use Illuminate\Http\Request;


class BarangController extends Controller
{
    
    public function index()
    {
        $data = Barang::with('kategori')->get(); // Gunakan nama variabel plural
        return view('Barang.index', compact('data')); // Kirim data ke view
    }

    public function getBarang()
    {
        $data = Barang::all();
        return response()->json($data); // Bukan return view(...)
    }

    public function store(Request $request)
    {
    $request->validate([
        'nama_barang' => 'required|string',
        'kategori_id' => 'required|exists:kategori_barangs,id',
        'stok' => 'required|integer',
        'keterangan' => 'nullable|string',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only(['nama_barang', 'kategori_id', 'stok', 'keterangan']);

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('barang', 'public');
    }

    Barang::create($data);

    return redirect('/barang')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = KategoriBarang::all();
        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_barangs,id',
            'nama_barang' => 'required|string',
            'stok' => 'required|integer',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok' => $request->stok,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil diupdate');
    }

    public function create()
    {
        $kategori = KategoriBarang::all(); // Mengambil semua data kategori
        return view('Barang.create', compact('kategori')); // Kirim ke view
    }

    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect('/barang')->with('success', 'Barang berhasil dihapus');
    }
}
