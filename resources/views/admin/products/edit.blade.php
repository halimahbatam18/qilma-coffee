<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f0;
            color: #26352b;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #183d2b;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .brand small {
            display: block;
            font-size: 12px;
            font-weight: normal;
            margin-top: 8px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #376b4c;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
        }

        .form-card {
            background: white;
            max-width: 850px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .form-card h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .form-description {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            outline: none;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #376b4c;
            box-shadow: 0 0 0 3px rgba(55,107,76,0.10);
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 6px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .btn-update {
            background: #183d2b;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-update:hover {
            background: #376b4c;
        }

        .btn-back {
            background: #eee9dc;
            color: #183d2b;
            padding: 13px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-back:hover {
            background: #e2dac8;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        ☕ QILMA COFFEE
        <small>Fresh Coffee Everyday</small>
    </div>

    <a href="{{ route('dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('products.index') }}" class="active">☕ Produk</a>
    <a href="{{ route('orders.index') }}">🧾 Pesanan</a>
    <a href="{{ route('customers.index') }}">👥 Pelanggan</a>
    <a href="{{ route('expenses.index') }}">💰 Pengeluaran</a>
</div>

<div class="main">

    <div class="header">
        <h1>Edit Produk ✏️</h1>
        <p>Perbarui informasi produk QILMA COFFEE.</p>
    </div>

    <div class="form-card">

        <h2>📦 Informasi Produk</h2>
        <p class="form-description">
            Ubah data produk sesuai informasi terbaru.
        </p>

        @if ($errors->any())
            <div style="background:#fdeaea; color:#a93226; padding:15px; border-radius:8px; margin-bottom:20px;">
                Mohon periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text"
                       name="nama_produk"
                       value="{{ old('nama_produk', $product->nama_produk) }}"
                       placeholder="Masukkan nama produk"
                       required>
                @error('nama_produk')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Coffee" {{ old('kategori', $product->kategori) == 'Coffee' ? 'selected' : '' }}>Coffee</option>
                    <option value="Non-Coffee" {{ old('kategori', $product->kategori) == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
                    <option value="Food" {{ old('kategori', $product->kategori) == 'Food' ? 'selected' : '' }}>Food</option>
                </select>
                @error('kategori')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number"
                       name="harga"
                       value="{{ old('harga', $product->harga) }}"
                       min="0"
                       placeholder="Masukkan harga produk"
                       required>
                @error('harga')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Stok Produk</label>
                <input type="number"
                       name="stok"
                       value="{{ old('stok', $product->stok) }}"
                       min="0"
                       placeholder="Masukkan jumlah stok"
                       required>
                @error('stok')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi Produk</label>
                <textarea name="deskripsi"
                          placeholder="Tuliskan deskripsi produk...">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-update">
                    💾 Update Produk
                </button>

                <a href="{{ route('products.index') }}" class="btn-back">
                    ← Kembali
                </a>
            </div>

        </form>
    </div>
</div>

</body>
</html>