<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan Baku | QILMA COFFEE</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f0;
            color: #333;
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
            text-align: center;
        }

        .subtitle {
            text-align: center;
            font-size: 12px;
            color: #d5dfd7;
            margin: 10px 0 40px;
        }

        .menu a {
            display: block;
            color: #eee;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 10px;
            border-radius: 7px;
        }

        .menu a:hover, .menu a.active {
            background: #315b43;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .header { margin-bottom: 30px; }

        .header h1 {
            color: #183d2b;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .header p { color: #777; }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
            max-width: 850px;
        }

        .card h2 {
            color: #183d2b;
            margin-bottom: 25px;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
            color: #444;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #183d2b;
        }

        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 6px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save {
            background: #183d2b;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-save:hover { background: #315b43; }

        .btn-back {
            background: #eee;
            color: #333;
            padding: 12px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        @media(max-width: 768px) {
            .sidebar { width: 180px; }
            .main { margin-left: 180px; padding: 20px; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">QILMA COFFEE</div>
    <div class="subtitle">ADMIN PANEL</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('products.index') }}">☕ Produk</a>
        <a href="{{ route('orders.index') }}">📋 Pesanan</a>
        <a href="{{ route('customers.index') }}">👥 Pelanggan</a>
        <a href="{{ route('raw-materials.index') }}" class="active">📦 Stok Bahan Baku</a>
        <a href="{{ route('expenses.index') }}">💰 Pengeluaran</a>
    </nav>
</aside>

<main class="main">

    <div class="header">
        <h1>Edit Bahan Baku ✏️</h1>
        <p>Perbarui informasi persediaan bahan baku QILMA COFFEE.</p>
    </div>

    <div class="card">

        <h2>Form Edit Bahan Baku</h2>

        <form action="{{ route('raw-materials.update', $rawMaterial->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Bahan Baku</label>
                <input type="text" name="nama_bahan"
                    value="{{ old('nama_bahan', $rawMaterial->nama_bahan) }}"
                    required>
                @error('nama_bahan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kategori Bahan Baku</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach([
                        'Bahan Minuman',
                        'Bahan Makanan',
                        'Packaging',
                        'Operasional',
                        'Lainnya'
                    ] as $kategori)

                        <option value="{{ $kategori }}"
                            {{ old('kategori', $rawMaterial->kategori) == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>

                    @endforeach
                </select>
                @error('kategori')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="stok" step="0.01"
                        min="0"
                        value="{{ old('stok', $rawMaterial->stok) }}"
                        required>
                    @error('stok')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <select name="satuan" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach(['kg', 'gram', 'liter', 'ml', 'pcs', 'pack', 'botol', 'box'] as $satuan)
                            <option value="{{ $satuan }}"
                                {{ old('satuan', $rawMaterial->satuan) == $satuan ? 'selected' : '' }}>
                                {{ $satuan }}
                            </option>
                        @endforeach
                    </select>
                    @error('satuan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Stok Minimum</label>
                    <input type="number" name="stok_minimum"
                        step="0.01" min="0"
                        value="{{ old('stok_minimum', $rawMaterial->stok_minimum) }}"
                        required>
                    @error('stok_minimum')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli"
                        min="0" step="0.01"
                        value="{{ old('harga_beli', $rawMaterial->harga_beli) }}">
                    @error('harga_beli')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="buttons">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('raw-materials.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</main>

</body>
</html>