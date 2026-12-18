<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif !important;
            font-weight: 400 !important;
        }

        body {
            background: #f7f6f1;
            color: #252525;
            font-size: 14px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: #183d2b;
            color: white;
            padding: 25px 15px;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #ffffff30;
        }

        .brand h2 {
            font-size: 23px;
            letter-spacing: 2px;
            font-weight: 400 !important;
        }

        .brand p {
            color: #d6dfd7;
            font-size: 11px;
            margin-top: 7px;
            font-weight: 400 !important;
        }

        .menu-title {
            color: #c9d5cb;
            font-size: 12px;
            margin: 25px 10px 12px;
            font-weight: 400 !important;
        }

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 400 !important;
        }

        .menu a:hover,
        .menu a.active {
            background: #e8e1d0;
            color: #183d2b;
            font-weight: 400 !important;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
        }

        .logout button {
            width: 100%;
            padding: 13px;
            background: #315b42;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 400 !important;
        }

        .logout button:hover {
            background: #426d52;
        }

        /* MAIN */
        .main {
            margin-left: 230px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h2 {
            color: #183d2b;
            font-size: 22px;
            font-weight: 400 !important;
        }

        .user {
            background: white;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 400 !important;
        }

        /* JUDUL HALAMAN */
        .page-title {
            margin-bottom: 22px;
        }

        .page-title h1 {
            color: #183d2b;
            font-size: 28px;
            font-weight: 400 !important;
            margin-bottom: 7px;
        }

        .page-title p {
            color: #777;
            font-size: 15px;
            font-weight: 400 !important;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 12px #00000008;
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 12px;
            font-weight: 400 !important;
        }

        .stat-card p {
            color: #777;
            font-size: 14px;
            margin-bottom: 13px;
            font-weight: 400 !important;
        }

        .stat-card h2 {
            color: #183d2b;
            font-size: 25px;
            font-weight: 400 !important;
        }

        /* PANEL */
        .panel {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 12px #00000008;
        }

        .panel h3 {
            color: #183d2b;
            font-size: 18px;
            font-weight: 400 !important;
            margin-bottom: 18px;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            font-weight: 400 !important;
        }

        th {
            color: #183d2b;
            background: #f7f6f1;
        }

        td {
            color: #555;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
            font-weight: 400 !important;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 400 !important;
        }

        .paid {
            background: #e2f3e6;
            color: #183d2b;
        }

        .pending {
            background: #fff1d6;
            color: #946200;
        }

        /* PASTIKAN SEMUA TEKS TIDAK BOLD */
        .sidebar *,
        .main *,
        .sidebar *::before,
        .sidebar *::after,
        .main *::before,
        .main *::after {
            font-weight: 400 !important;
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 17px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                gap: 12px;
                flex-wrap: wrap;
            }

            .page-title h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <h2>☕ QILMA</h2>
        <h2>COFFEE</h2>
        <p>FRESH COFFEE EVERYDAY</p>
    </div>

    <p class="menu-title">MENU KASIR</p>

    <nav class="menu">
        <a href="{{ route('cashier.dashboard') }}" class="active">
            🏠 Dashboard
        </a>

        <a href="{{ route('cashier.transactions.create') }}">
            🛒 Transaksi Baru
        </a>

        <a href="{{ route('cashier.orders') }}">
            📋 Pesanan Masuk
        </a>

        <a href="{{ route('cashier.history') }}">
            🧾 Riwayat Transaksi
        </a>

        <a href="{{ route('profile.edit') }}">
            👤 Profil
        </a>
    </nav>

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">↪ Logout</button>
        </form>
    </div>

</aside>

<!-- KONTEN DASHBOARD -->
<main class="main">

    <div class="topbar">
        <h2>Dashboard Kasir</h2>

        <div class="user">
            👤 {{ auth()->user()->name }}
        </div>
    </div>

    <div class="page-title">
        <h1>Selamat Datang, {{ auth()->user()->name }} ☕</h1>
        <p>Ringkasan aktivitas kasir QILMA COFFEE hari ini.</p>
    </div>

    <!-- STATISTIK -->
    <div class="stats">

        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <p>Pesanan Hari Ini</p>
            <h2>{{ $ordersToday }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <p>Transaksi Selesai</p>
            <h2>{{ $completedTransactions }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <p>Total Pendapatan</p>
            <h2>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h2>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <p>Menunggu Pembayaran</p>
            <h2>{{ $pendingOrders }}</h2>
        </div>

    </div>

    <!-- TRANSAKSI TERBARU -->
    <section class="panel">

        <h3>🧾 Transaksi Terbaru</h3>

        <div class="table-wrapper">
            <table>

                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestOrders as $order)
                        <tr>
                            <td>{{ $order->nomor_pesanan }}</td>

                            <td>{{ $order->nama_pelanggan }}</td>

                            <td>
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>

                            <td>{{ $order->metode_pembayaran }}</td>

                            <td>
                                @if(in_array($order->status_pembayaran, ['dibayar', 'lunas']))
                                    <span class="status paid">
                                        {{ ucfirst($order->status_pembayaran) }}
                                    </span>
                                @else
                                    <span class="status pending">
                                        {{ ucfirst($order->status_pembayaran) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

</main>

</body>
</html>