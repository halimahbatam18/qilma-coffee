<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian Bahan Baku | QILMA COFFEE</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6f2;
            color: #26352b;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #183d2b;
            font-size: 25px;
        }

        .subtitle {
            color: #777;
            margin-top: 7px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        .success {
            background: #e4f5e9;
            color: #246b3a;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f5f7f3;
            color: #183d2b;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
        }

        .price {
            font-weight: bold;
            color: #183d2b;
        }

        @media(max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Pembelian Bahan Baku</h1>
            <p class="subtitle">
                Riwayat pembelian stok QILMA COFFEE
            </p>
        </div>

        <a href="{{ route('material-purchases.create') }}" class="btn">
            + Tambah Pembelian
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Bahan</th>
                    <th>Jumlah</th>
                    <th>Harga Total</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $purchase->tanggal_pembelian->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $purchase->rawMaterial->nama_bahan ?? '-' }}
                        </td>

                        <td>
                            {{ number_format($purchase->jumlah, 2, ',', '.') }}
                            {{ $purchase->rawMaterial->satuan ?? '' }}
                        </td>

                        <td class="price">
                            Rp {{ number_format($purchase->harga_total, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $purchase->keterangan ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada riwayat pembelian bahan baku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>