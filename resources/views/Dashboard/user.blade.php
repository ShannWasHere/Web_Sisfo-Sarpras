<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda User</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f8f9fa;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 20px;
        }

        .menu a {
            display: block;
            margin: 10px 0;
            padding: 10px 15px;
            background: #2ecc71;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .menu a:hover {
            background: #27ae60;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hai, {{ $user->name }}</h1>
        <p>Selamat datang di halaman user SISFO SARPRAS.</p>

        <div class="menu">
            <a href="#">Lihat Barang</a>
            <a href="#">Form Peminjaman</a>
            <a href="#">Form Pengembalian</a>
            <a href="#">Riwayat Peminjaman</a>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button style="margin-top:20px">Logout</button>
        </form>
    </div>
</body>
</html>
