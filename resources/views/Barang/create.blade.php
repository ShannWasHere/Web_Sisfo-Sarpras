<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 50px; }
        .form-box {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label, input, select, textarea, button, input[type="file"] {
            display: block;
            width: 100%;
            margin-bottom: 15px;
        }
        input, select, textarea, input[type="file"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background: #3498db;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background: #2980b9; }
        a {
            text-align: center;
            display: block;
            margin-top: 10px;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Tambah Barang</h2>
    <form action="/barang" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" required>

        <label>Kategori:</label>
        <select name="kategori_id" required>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
            @endforeach
        </select>

        <label>Stok:</label>
        <input type="number" name="stok" required>

        <label>Keterangan:</label>
        <textarea name="keterangan"></textarea>

        <label>Gambar Barang:</label>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit">Simpan</button>
    </form>

    <a href="/barang">← Kembali</a>
</div>

</body>
</html>
