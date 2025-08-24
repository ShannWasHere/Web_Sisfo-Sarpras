<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --danger: #e74c3c;
            --dark: #2c3e50;
            --light: #f5f5f5;
            --gray: #ecf0f1;
            --tbblue: #1B4B6Cff;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--light);
            margin: 0;
            padding: 0;
        }

        .navbar {
            background: var(--tbblue);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-nav {
            display: flex;
            gap: 1rem;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background 0.3s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background: var(--danger);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        h2 {
            color: var(--dark);
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .btn-green {
            background-color: var(--secondary);
            color: white;
        }

        .btn-green:hover {
            background-color: #27ae60;
            transform: translateY(-2px);
        }

        .btn-blue {
            background-color: var(--primary);
            color: white;
        }

        .btn-blue:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            overflow-x: auto;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        table th {
            background-color: var(--gray);
            color: var(--dark);
            font-weight: 600;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .action-btns {
            white-space: nowrap;
        }

        .action-btns a, .action-btns button {
            display: inline-block;
            margin-right: 6px;
            text-decoration: none;
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .edit-btn {
            background-color: var(--primary);
            color: white;
        }

        .edit-btn:hover {
            background-color: #2980b9;
            transform: translateY(-1px);
        }

        .delete-btn {
            background-color: var(--danger);
            color: white;
        }

        .delete-btn:hover {
            background-color: #c0392b;
            transform: translateY(-1px);
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
            transition: transform 0.3s;
        }

        .product-img:hover {
            transform: scale(1.5);
            z-index: 10;
            position: relative;
        }

        .img-col {
            width: 100px;
        }

        .no-data {
            text-align: center;
            padding: 2rem;
            color: #7f8c8d;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
            }
            
            .navbar-nav {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .user-info {
                margin-top: 1rem;
                flex-direction: column;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">SISFO SARPRAS</div>
        <div class="navbar-nav">
            <a href="{{ url('/kategori') }}" class="nav-link">Kategori</a>
            <a href="{{ url('/barang') }}" class="nav-link">Barang</a>
            <a href="{{ url('/peminjaman') }}" class="nav-link">Peminjaman</a>
            <a href="{{ url('/pengembalian') }}" class="nav-link">Pengembalian</a>
            <a href="{{ url('/laporan/stok') }}" class="nav-link">Laporan</a>
        </div>
        <div class="user-info">
            <span>Hello, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Data Barang</h2>
            <div>
                <a href="/dashboard" class="btn btn-blue">← Kembali</a>
                <a href="/barang/create" class="btn btn-green">+ Tambah Barang</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td class="action-btns">
                        <a href="/barang/{{ $item->id }}/edit" class="edit-btn">Edit</a>

                        <form action="/barang/{{ $item->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="no-data">Tidak ada data barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
