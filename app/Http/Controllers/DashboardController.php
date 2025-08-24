<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function admin()
    {
        $user = Auth::user();

        $jumlahBarang = Barang::count();
        $jumlahKategori = KategoriBarang::count();
        $jumlahPeminjaman = Peminjaman::count();
        $jumlahPengembalian = Pengembalian::count();

        return view('dashboard.admin', compact('user', 'jumlahBarang', 'jumlahKategori', 'jumlahPeminjaman', 'jumlahPengembalian'));
    }
}