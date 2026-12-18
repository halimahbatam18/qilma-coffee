<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: 86%;
            max-width: 1100px;
            margin: 45px auto;
        }

        h1 {
            margin-bottom: 25px;
        }

        .cart-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .success {
            background: #d8f3dc;
            color: #183d2b;
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #183d2b;
            color: white;
        }

        input[type="number"] {
            width: 65px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .btn {
            border: none;
            background: #183d2b;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button:hover, .btn:hover {
            background: #28583e;
        }

        .delete {
            background: #b83232;
        }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin-top: 25px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .empty {
            text-align: center;
            padding: 35px;
        }

        @media(max-width: 650px) {
            .container {
                width: 95%;
            }

            .cart-box {
                padding: 12px;
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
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

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(count($cart) > 0)

        <div class="cart-box">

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
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item['nama_produk'] }}</td>

                            <td>
                                Rp {{ number_format($item['harga'], 0, ',', '.') }}
                            </td>

                            <td>
                                <form action="{{ route('cart.update', $id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <input type="number"
                                           name="quantity"
                                           value="{{ $item['quantity'] }}"
                                           min="1"
                                           required>

                                    <button type="submit">Update</button>
                                </form>
                            </td>

                            <td>
                                Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}
                            </td>

                            <td>
                                <form action="{{ route('cart.remove', $id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete">
                                        Hapus
                                    </button>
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

                <a href="#" class="btn">
                    Checkout
                </a>
            </div>

        </div>

    @else

        <div class="cart-box empty">
            <h2>Keranjang masih kosong 🛒</h2>
            <p style="margin: 15px 0;">
                Yuk, pilih menu favoritmu di QILMA COFFEE!
            </p>

            <a href="{{ route('shop') }}" class="btn">
                Lihat Menu
            </a>
        </div>

    @endif

</div>

</body>
</html>