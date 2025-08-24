<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SISFO SARPRAS</title>
    <style>
        :root {
            --primary: #3498db;
            --secondary:rgb(50, 177, 103);
            --warning: #f39c12;
            --danger: #c0392b;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --red:rgb(197, 64, 64);
            --tbblue: #1B4B6Cff;
            --celestial-blue: #4992CEff;

        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--light);
            min-height: 100vh;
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
            background: #992d22;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .welcome-message {
            margin-bottom: 2rem;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            flex: 1;
            min-width: 220px;
            background: var(--primary);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .card.green { background: var(--secondary); }
        .card.orange { background: var(--warning); }
        .card.red { background: var(--red); }
        .card.blue { background: var(--celestial-blue)}

        .card h2 {
            font-size: 40px;
            margin: 10px 0;
        }

        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 2rem;
        }

        .quick-actions a {
            flex: 1;
            min-width: 150px;
            text-align: center;
            padding: 15px;
            background: var(--dark);
            color: white;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .quick-actions a:hover {
            background: var(--primary);
            transform: translateY(-3px);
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
            
            .card {
                min-width: 100%;
            }
            
            .quick-actions a {
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">SISFO SARPRAS</div>
        <div class="navbar-nav">
            <!-- <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a> -->
            <a href="{{ url('/kategori') }}" class="nav-link">Kategori</a>
            <a href="{{ url('/barang') }}" class="nav-link">Barang</a>
            <a href="{{ url('/peminjaman') }}" class="nav-link">Peminjaman</a>
            <a href="{{ url('/pengembalian') }}" class="nav-link">Pengembalian</a>
            <a href="{{ url('/laporan/stok') }}" class="nav-link">Laporan</a>
        </div>
        <div class="user-info">
            <span>Hello, {{ $user->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-message">
            <h1>Dashboard</h1>
            <p>Selamat Datang Admin!</p>
        </div>

        <div class="stats">
            <div class="card">
                <div>Total Barang</div>
                <h2>{{ $jumlahBarang }}</h2>
            </div>
            <div class="card orange">
                <div>Total Kategori</div>
                <h2>{{ $jumlahKategori }}</h2>
            </div>
            <div class="card green">
                <div>Total Peminjaman</div>
                <h2>{{ $jumlahPeminjaman }}</h2>
            </div>
            <div class="card red">
                <div>Total Pengembalian</div>
                <h2>{{ $jumlahPengembalian }}</h2>
            </div>
        </div>

        
    </div>

    <!-- Font Awesome for icons (optional) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</body>
</html>