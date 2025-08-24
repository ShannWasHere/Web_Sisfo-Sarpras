<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; padding: 50px; }
        .form-box { max-width: 400px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        label, input, button { display: block; width: 100%; margin-bottom: 15px; }
        input { padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
        button { background: #2ecc71; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; }
        button:hover { background: #27ae60; }
        a { text-align: center; display: block; margin-top: 10px; color: #2ecc71; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Edit Kategori</h2>
    <form action="/kategori/{{ $kategori->id }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required>
        <button type="submit">Update</button>
    </form>
    <a href="/kategori">← Kembali</a>
</div>

</body>
</html>
