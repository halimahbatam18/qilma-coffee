<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan | QILMA COFFEE</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f0;
            padding: 30px;
            margin: 0;
        }

        .container {
            max-width: 650px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            color: #183d2b;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 17px;
            font-weight: bold;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #183d2b;
        }

        .nomor-antrean {
            background: #f0f3ed;
            color: #183d2b;
            font-weight: bold;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button {
            padding: 12px 20px;
            background: #183d2b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #24583e;
        }

        .back {
            display: inline-block;
            padding: 12px 20px;
            background: #eee;
            color: #333;
            border-radius: 6px;
            text-decoration: none;
        }

        .back:hover {
            background: #ddd;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Pesanan</h2>
    <p class="subtitle">Masukkan informasi pesanan pelanggan QILMA COFFEE.</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <label>Nomor Antrean</label>
        <input
            type="text"
            name="nomor_pesanan"
            value="{{ $nomorPesanan }}"
            class="nomor-antrean"
            readonly
        >

        <label>Nama Pelanggan</label>
        <input
            type="text"
            name="nama_pelanggan"
            value="{{ old('nama_pelanggan') }}"
            placeholder="Masukkan nama pelanggan"
            required
        >

        <label>Tanggal Pesanan</label>
        <input
            type="datetime-local"
            name="tanggal_pesanan"
            value="{{ old('tanggal_pesanan') }}"
            required
        >

        <label>Total Harga (Rp)</label>
        <input
            type="number"
            name="total_harga"
            min="0"
            step="0.01"
            value="{{ old('total_harga') }}"
            placeholder="Contoh: 25000"
            required
        >

        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran">
            <option value="">Pilih Pembayaran</option>
            <option value="Cash" {{ old('metode_pembayaran') == 'Cash' ? 'selected' : '' }}>Cash</option>
            <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
            <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
        </select>

        <label>Status Pesanan</label>
        <select name="status" required>
            <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
        </select>

        <div class="button-group">
            <button type="submit">Simpan Pesanan</button>
            <a href="{{ route('orders.index') }}" class="back">Kembali</a>
        </div>

    </form>

</div>

</body>
</html>