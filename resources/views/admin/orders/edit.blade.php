<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pesanan | QILMA COFFEE</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f0;
            padding: 30px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }
        h2 { color: #183d2b; }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button {
            margin-top: 22px;
            padding: 12px 20px;
            background: #183d2b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        a { color: #183d2b; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Pesanan</h2>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nomor Pesanan</label>
        <input type="text" name="nomor_pesanan"
            value="{{ old('nomor_pesanan', $order->nomor_pesanan) }}" required>

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan"
            value="{{ old('nama_pelanggan', $order->nama_pelanggan) }}" required>

        <label>Tanggal Pesanan</label>
        <input type="datetime-local" name="tanggal_pesanan"
            value="{{ old('tanggal_pesanan', \Carbon\Carbon::parse($order->tanggal_pesanan)->format('Y-m-d\TH:i')) }}" required>

        <label>Total Harga</label>
        <input type="number" name="total_harga" min="0" step="0.01"
            value="{{ old('total_harga', $order->total_harga) }}" required>

        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran">
            <option value="">Pilih Pembayaran</option>
            <option value="Cash" {{ old('metode_pembayaran', $order->metode_pembayaran) == 'Cash' ? 'selected' : '' }}>Cash</option>
            <option value="QRIS" {{ old('metode_pembayaran', $order->metode_pembayaran) == 'QRIS' ? 'selected' : '' }}>QRIS</option>
            <option value="Transfer" {{ old('metode_pembayaran', $order->metode_pembayaran) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
        </select>

        <label>Status Pesanan</label>
        <select name="status" required>
            @foreach(['pending', 'diproses', 'selesai', 'dibatalkan'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $order->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit">Update Pesanan</button>
    </form>

    <p><a href="{{ route('orders.index') }}">← Kembali ke Data Pesanan</a></p>
</div>
</body>
</html>