<?php

namespace App\Http\Controllers;

use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    public function index()
    {
        $kategori = KategoriBarang::all();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string',
        ]);

        KategoriBarang::create($request->all());

        return redirect('/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriBarang::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string',
        ]);

        $kategori = KategoriBarang::findOrFail($id);
        $kategori->update($request->all());

        return redirect('/kategori')->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy($id)
    {
        KategoriBarang::destroy($id);
        return redirect('/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
