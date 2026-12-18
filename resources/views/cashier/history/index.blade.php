<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Transaksi | QILMA COFFEE</title>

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
}

.brand p {
    font-size: 11px;
    color: #d6dfd7;
    margin-top: 7px;
}

.menu-title {
    color: #c9d5cb;
    font-size: 12px;
    margin: 25px 10px 12px;
}

.menu a {
    display: block;
    padding: 13px;
    margin-bottom: 8px;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
}

.menu a:hover,
.menu a.active {
    background: #e8e1d0;
    color: #183d2b;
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
}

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
}

.user {
    background: white;
    padding: 12px 18px;
    border-radius: 9px;
}

.heading {
    margin-bottom: 22px;
}

.heading h1 {
    color: #183d2b;
    font-size: 28px;
    margin-bottom: 7px;
}

.heading p {
    color: #777;
}

.panel {
    background: white;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 3px 12px #00000008;
}

.panel h3 {
    color: #183d2b;
    font-size: 18px;
    margin-bottom: 18px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

th, td {
    text-align: left;
    padding: 14px 12px;
    border-bottom: 1px solid #eee;
    font-size: 13px;
    font-weight: 400 !important;
    vertical-align: top;
}

th {
    background: #f5efdf;
    color: #183d2b;
    white-space: nowrap;
}

td {
    color: #555;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    background: #e2f3e6;
    color: #246b38;
    white-space: nowrap;
}

.empty {
    text-align: center;
    color: #888;
    padding: 35px;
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
        padding: 18px;
    }

    .topbar {
        flex-wrap: wrap;
        gap: 12px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <h2>☕ QILMA</h2>
        <h2>COFFEE</h2>
        <p>FRESH COFFEE EVERYDAY</p>
    </div>

    <p class="menu-title">MENU KASIR</p>

    <nav class="menu">
        <a href="{{ route('cashier.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('cashier.transactions.create') }}">🛒 Transaksi Baru</a>
        <a href="{{ route('cashier.orders') }}">📋 Pesanan Masuk</a>
        <a href="{{ route('cashier.history') }}" class="active">🧾 Riwayat Transaksi</a>
        <a href="{{ route('profile.edit') }}">👤 Profil</a>
    </nav>

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">↪ Logout</button>
        </form>
    </div>
</aside>

<main class="main">

    <div class="topbar">
        <h2>Riwayat Transaksi</h2>
        <div class="user">👤 {{ auth()->user()->name }}</div>
    </div>

    <div class="heading">
        <h1>Riwayat Transaksi 🧾</h1>
        <p>Daftar seluruh transaksi yang sudah berhasil dibayar.</p>
    </div>

    <div class="panel">
        <h3>Transaksi Berhasil</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Metode Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->nomor_pesanan }}</td>
                            <td>{{ $order->nama_pelanggan }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($order->tanggal_pesanan)->format('d/m/Y H:i') }}
                            </td>
                            <td>{{ $order->metode_pembayaran }}</td>
                            <td>
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="status">
                                    {{ ucfirst($order->status_pembayaran) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada riwayat transaksi.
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