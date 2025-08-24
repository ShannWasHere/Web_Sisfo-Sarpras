<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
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
        .image-preview {
            max-width: 100%;
            margin-bottom: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>Edit Barang</h2>
    <form action="/barang/{{ $barang->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" required>

        <label>Kategori:</label>
        <select name="kategori_id" required>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" {{ $barang->kategori_id == $item->id ? 'selected' : '' }}>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>

        <label>Stok:</label>
        <input type="number" name="stok" value="{{ $barang->stok }}" required>

        <label>Keterangan:</label>
        <textarea name="keterangan">{{ $barang->keterangan }}</textarea>

        <label>Gambar Barang Saat Ini:</label>
        @if($barang->gambar)
            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="Gambar Barang" class="image-preview">
        @else
            <p>Tidak ada gambar</p>
        @endif

        <label>Ubah Gambar Barang (kosongkan jika tidak ingin mengubah):</label>
        <input type="file" name="gambar" accept="image/*">

        <button type="submit">Update</button>
    </form>

    <a href="/barang">← Kembali</a>
</div>

</body>
</html>