<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengeluaran | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f0;
            color: #333;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            color: #183d2b;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
        }

        .card {
            background: white;
            max-width: 750px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h2 {
            color: #183d2b;
            margin-bottom: 10px;
        }

        .description {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #183d2b;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .alert {
            background: #fdeaea;
            color: #c62828;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .button-group {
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

        .btn-save:hover {
            background: #315b43;
        }

        .btn-back {
            background: #eee;
            color: #333;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 7px;
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 180px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@include('partials.sidebar')

<main class="main">

    <div class="header">
        <h1>Tambah Pengeluaran 💰</h1>
        <p>Catat pembelian bahan baku dan kebutuhan operasional QILMA COFFEE.</p>
    </div>

    <div class="card">

        <h2>Formulir Pembelian</h2>
        <p class="description">
            Lengkapi informasi barang atau kebutuhan yang dibeli.
        </p>

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf

            <label>Nama Barang / Kebutuhan *</label>
            <input
                type="text"
                name="nama_pengeluaran"
                value="{{ old('nama_pengeluaran') }}"
                placeholder="Contoh: Biji kopi Arabika"
                required
            >

            <label>Kategori Pembelian *</label>
            <select name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Bahan Baku" {{ old('kategori') == 'Bahan Baku' ? 'selected' : '' }}>Bahan Baku</option>
                <option value="Operasional" {{ old('kategori') == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                <option value="Peralatan" {{ old('kategori') == 'Peralatan' ? 'selected' : '' }}>Peralatan</option>
                <option value="Packaging" {{ old('kategori') == 'Packaging' ? 'selected' : '' }}>Packaging</option>
                <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>

            <label>Jumlah Biaya (Rp) *</label>
            <input
                type="number"
                name="jumlah"
                min="0"
                step="0.01"
                value="{{ old('jumlah') }}"
                placeholder="Contoh: 250000"
                required
            >

            <label>Tanggal Pembelian *</label>
            <input
                type="date"
                name="tanggal"
                value="{{ old('tanggal') }}"
                required
            >

            <label>Keterangan</label>
            <textarea
                name="keterangan"
                placeholder="Contoh: Pembelian 2 kg biji kopi untuk persediaan"
            >{{ old('keterangan') }}</textarea>

            <div class="button-group">
                <button type="submit" class="btn-save">
                    Simpan Pengeluaran
                </button>

                <a href="{{ route('expenses.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

</body>
</html>