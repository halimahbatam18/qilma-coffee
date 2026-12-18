<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | QILMA COFFEE</title>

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
            margin-bottom: 10px;
        }

        .brand-subtitle {
            text-align: center;
            font-size: 12px;
            color: #d5dfd7;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            color: #eee;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 10px;
            border-radius: 7px;
        }

        .menu a:hover,
        .menu a.active {
            background: #315b43;
            color: white;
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
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .customer-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        .customer-card h2 {
            color: #183d2b;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .customer-card p {
            color: #777;
            font-size: 14px;
            margin-top: 5px;
        }

        .total-box {
            background: #eaf1eb;
            padding: 15px 22px;
            border-radius: 9px;
            text-align: center;
            color: #183d2b;
        }

        .total-box h3 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .total-box p {
            color: #315b43;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h2 {
            color: #183d2b;
            font-size: 21px;
            margin-bottom: 22px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #183d2b;
            color: white;
        }

        tbody tr:hover {
            background: #fafbf8;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff1d6;
            color: #a66b00;
        }

        .diproses {
            background: #e0edff;
            color: #245ca6;
        }

        .selesai {
            background: #e1f4e5;
            color: #216438;
        }

        .dibatalkan {
            background: #ffe3e3;
            color: #b42323;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        .btn-back {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .btn-back:hover {
            background: #315b43;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 180px;
            }

            .main {
                margin-left: 180px;
                padding: 20px;
            }

            .header h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">QILMA COFFEE</div>
        <div class="brand-subtitle">ADMIN PANEL</div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('products.index') }}">☕ Produk</a>
            <a href="{{ route('orders.index') }}">📋 Pesanan</a>
            <a href="{{ route('customers.index') }}" class="active">👥 Pelanggan</a>
            <a href="{{ route('expenses.index') }}">💰 Pengeluaran</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="header">
            <h1>Riwayat Pesanan 🧾</h1>
            <p>Daftar seluruh transaksi pelanggan QILMA COFFEE.</p>
        </div>

        <a href="{{ route('customers.index') }}" class="btn-back">
            ← Kembali ke Data Pelanggan
        </a>

        <!-- INFORMASI PELANGGAN -->
        <div class="customer-card">
            <div>
                <h2>{{ $customer->nama_pelanggan }}</h2>
                <p>📧 {{ $customer->email ?? '-' }}</p>
                <p>📱 {{ $customer->nomor_hp ?? '-' }}</p>
            </div>

            <div class="total-box">
                <h3>{{ $orders->count() }}</h3>
                <p>Total Pesanan</p>
            </div>
        </div>

        <!-- TABEL RIWAYAT -->
        <div class="card">

            <h2>📋 Daftar Riwayat Pesanan</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Pesanan</th>
                            <th>Tanggal Pesanan</th>
                            <th>Total Harga</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $order->nomor_pesanan }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($order->tanggal_pesanan)->format('d-m-Y H:i') }}
                                </td>
                                <td>
                                    Rp{{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>
                                <td>{{ $order->metode_pembayaran ?? '-' }}</td>
                                <td>
                                    <span class="status {{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Pelanggan ini belum memiliki pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>

</body>
</html>