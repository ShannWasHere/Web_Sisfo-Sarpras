<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\KategoriBarang;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seeder untuk tabel users
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Seeder untuk tabel kategori_barangs
        KategoriBarang::create([
            'nama_kategori' => 'Elektronik',
        ]);

        KategoriBarang::create([
            'nama_kategori' => 'Furniture',
        ]);

        // Seeder untuk tabel barangs
        Barang::create([
            'kategori_id' => 1, // Elektronik
            'nama_barang' => 'Laptop',
            'stok' => 10,
            'keterangan' => 'Laptop merk A',
        ]);

        Barang::create([
            'kategori_id' => 2, // Furniture
            'nama_barang' => 'Meja',
            'stok' => 5,
            'keterangan' => 'Meja kerja',
        ]);

        // Seeder untuk tabel peminjamans
        Peminjaman::create([
            'barang_id' => 1, // Laptop
            'peminjam' => 'John Doe',
            'jumlah' => 1,
            'tanggal_pinjam' => now(),
        ]);

        Peminjaman::create([
            'barang_id' => 2, // Meja
            'peminjam' => 'Jane Smith',
            'jumlah' => 1,
            'tanggal_pinjam' => now(),
        ]);

        // Seeder untuk tabel pengembalians
        Pengembalian::create([
            'peminjaman_id' => 1, // Peminjaman pertama
            'tanggal_kembali' => now(),
            'keterangan' => 'Barang dalam kondisi baik',
        ]);

        Pengembalian::create([
            'peminjaman_id' => 2, // Peminjaman kedua
            'tanggal_kembali' => now(),
            'keterangan' => 'Barang sedikit rusak',
        ]);
    }
}
