<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 50px; }
        .form-box { max-width: 400px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label, input, button { display: block; width: 100%; margin-bottom: 15px; }
        input { padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #3498db; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background: #2980b9; }
        a { text-align: center; display: block; margin-top: 10px; color: #3498db; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Tambah Kategori</h2>
    <form action="/kategori" method="POST">
        @csrf
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit">Simpan</button>
    </form>
    <a href="/kategori">← Kembali</a>
</div>

</body>
</html>
