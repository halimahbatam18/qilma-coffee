<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang | QILMA COFFEE</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f0;
            color: #183d2b;
        }

        header {
            background: #183d2b;
            color: white;
            padding: 22px 7%;
        }

        header h2 {
            margin-bottom: 8px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }

        h1 {
            margin-bottom: 25px;
        }

        .cart-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #183d2b;
            color: white;
            padding: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        input[type="number"] {
            width: 65px;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #28583e;
        }

        .delete {
            background: #bd3d3d;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            font-size: 22px;
            font-weight: bold;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 25px;
        }

        .empty {
            text-align: center;
            padding: 30px;
        }
    </style>
</head>

<body>

<header>
    <h2>QILMA COFFEE</h2>
    <a href="{{ route('shop') }}">← Kembali ke Menu</a>
</header>

<div class="container">
    <h1>🛒 Keranjang Belanja</h1>

    <div class="cart-box">

        @php
            $cart = session('cart', []);
            $total = 0;
        @endphp

        @if(count($cart) > 0)

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($cart as $id => $item)
                        @php
                            $subtotal = $item['harga'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['nama_produk'] }}</td>
                            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>

                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="number" name="quantity"
                                        value="{{ $item['quantity'] }}" min="1" required>

                                    <button type="submit" class="btn">Update</button>
                                </form>
                            </td>

                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>

                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="total">
                Total: Rp {{ number_format($total, 0, ',', '.') }}
            </div>

            <div class="actions">
                <a href="{{ route('shop') }}" class="btn">
                    ← Lanjut Belanja
                </a>

                <a href="{{ route('checkout.index') }}" class="btn">
                    Checkout
                </a>
            </div>

        @else

            <div class="empty">
                <h3>Keranjang masih kosong ☕</h3>
                <p style="margin: 15px 0;">Yuk, pilih menu favoritmu!</p>

                <a href="{{ route('shop') }}" class="btn">
                    Lihat Menu
                </a>
            </div>

        @endif

    </div>
</div>

</body>
</html>