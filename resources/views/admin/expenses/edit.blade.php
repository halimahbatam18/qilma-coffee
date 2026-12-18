<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengeluaran | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f0;
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #183d2b;
            color: white;
            padding: 30px 20px;
            min-height: 100vh;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 12px;
            margin-bottom: 35px;
            color: #d6e2d9;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #315d43;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 40px;
            min-width: 0;
        }

        .page-title {
            color: #183d2b;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .description {
            color: #777;
            margin-bottom: 30px;
        }

        /* FORM CARD */
        .form-container {
            max-width: 750px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .form-container h2 {
            color: #183d2b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #333;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #183d2b;
        }

        textarea {
            resize: vertical;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-update {
            background: #183d2b;
            color: white;
        }

        .btn-update:hover {
            background: #28583d;
        }

        .btn-back {
            background: #eee;
            color: #333;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">QILMA COFFEE</div>
        <div class="subtitle">ADMIN PANEL</div>

        <a href="{{ route('dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('products.index') }}">☕ Produk</a>
        <a href="{{ route('orders.index') }}">🧾 Pesanan</a>
        <a href="{{ route('customers.index') }}">👥 Pelanggan</a>
        <a href="{{ route('expenses.index') }}" class="active">💰 Pengeluaran</a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <h1 class="page-title">Edit Pengeluaran 💰</h1>
        <p class="description">
            Perbarui data pembelian barang dan kebutuhan operasional QILMA COFFEE.
        </p>

        <div class="form-container">

            <h2>📝 Form Edit Pengeluaran</h2>

            @if ($errors->any())
                <div style="background:#ffe5e5; color:#a00; padding:12px; border-radius:7px; margin-bottom:15px;">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul style="padding-left:20px; margin-top:8px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Nama Barang / Kebutuhan</label>
                <input
                    type="text"
                    name="nama_pengeluaran"
                    value="{{ old('nama_pengeluaran', $expense->nama_pengeluaran) }}"
                    placeholder="Contoh: Biji kopi, gula, susu"
                    required
                >

                <label>Kategori Pembelian</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>

                    @foreach(['Bahan Baku', 'Operasional', 'Peralatan', 'Packaging', 'Lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ old('kategori', $expense->kategori) == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>
                    @endforeach
                </select>

                <label>Jumlah Biaya (Rp)</label>
                <input
                    type="number"
                    name="jumlah"
                    min="0"
                    step="0.01"
                    value="{{ old('jumlah', $expense->jumlah) }}"
                    placeholder="Contoh: 250000"
                    required
                >

                <label>Tanggal Pembelian</label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ old('tanggal', \Carbon\Carbon::parse($expense->tanggal)->format('Y-m-d')) }}"
                    required
                >

                <label>Keterangan</label>
                <textarea
                    name="keterangan"
                    rows="4"
                    placeholder="Tambahkan keterangan pembelian..."
                >{{ old('keterangan', $expense->keterangan) }}</textarea>

                <div class="buttons">
                    <button type="submit" class="btn btn-update">
                        Update Pengeluaran
                    </button>

                    <a href="{{ route('expenses.index') }}" class="btn btn-back">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>