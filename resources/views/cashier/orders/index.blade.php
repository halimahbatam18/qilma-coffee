<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pesanan Masuk | QILMA COFFEE</title>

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
}

.user {
    background: white;
    padding: 12px 18px;
    border-radius: 9px;
    font-size: 14px;
}

/* HEADING */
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
    font-size: 14px;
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
    margin-bottom: 18px;
}

/* ALERT */
.alert {
    padding: 13px;
    margin-bottom: 15px;
    border-radius: 8px;
    background: #e6f4e9;
    color: #183d2b;
    font-size: 13px;
}

.alert.error {
    background: #fbe5e5;
    color: #a52d2d;
}

/* TABLE */
.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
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
    color: #183d2b;
    background: #f5efdf;
    white-space: nowrap;
}

td {
    color: #555;
}

.products {
    line-height: 1.8;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
    background: #f5efdf;
    color: #755a20;
    white-space: nowrap;
}

.status.paid {
    background: #e2f3e6;
    color: #246b38;
}

.status.cancelled {
    background: #fbe5e5;
    color: #a52d2d;
}

/* BUTTON */
.verify-btn {
    padding: 9px 13px;
    background: #183d2b;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 12px;
    cursor: pointer;
    white-space: nowrap;
}

.verify-btn:hover {
    background: #315b42;
}

.verified {
    color: #246b38;
    font-size: 12px;
    white-space: nowrap;
}

.waiting {
    color: #987321;
    font-size: 12px;
    white-space: nowrap;
}

.disabled-text {
    color: #999;
    font-size: 12px;
}

.empty {
    text-align: center;
    color: #888;
    padding: 35px;
}

/* RESPONSIVE */
@media(max-width: 1050px) {
    .main {
        padding: 22px;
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
        padding: 18px;
    }

    .topbar {
        gap: 12px;
        flex-wrap: wrap;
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
        <a href="{{ route('cashier.orders') }}" class="active">📋 Pesanan Masuk</a>
        <a href="{{ route('cashier.history') }}">🧾 Riwayat Transaksi</a>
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
        <h2>Pesanan Masuk</h2>

        <div class="user">
            👤 {{ auth()->user()->name }}
        </div>
    </div>

    <div class="heading">
        <h1>Daftar Pesanan 📋</h1>
        <p>Periksa pesanan online dan transaksi langsung pelanggan QILMA COFFEE.</p>
    </div>

    <div class="panel">

        <h3>Semua Pesanan</h3>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-wrap">
            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Detail Produk</th>
                        <th>Total</th>
                        <th>Metode</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $order->nomor_pesanan }}
                            </td>

                            <td>
                                {{ $order->nama_pelanggan }}
                            </td>

                            <td class="products">
                                @forelse($order->items as $item)
                                    {{ $item->nama_produk }}
                                    ({{ $item->jumlah }}x)
                                    <br>
                                @empty
                                    Tidak ada rincian produk
                                @endforelse
                            </td>

                            <td>
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $order->metode_pembayaran }}
                                <br>
                                <small>
                                    {{ ucfirst($order->sumber_pesanan) }}
                                </small>
                            </td>

                            <td>
                                <span class="status
                                    {{ in_array($order->status_pembayaran, ['dibayar', 'lunas']) ? 'paid' : '' }}">

                                    {{ ucfirst(str_replace('_', ' ', $order->status_pembayaran)) }}

                                </span>
                            </td>

                            <td>
                                <span class="status
                                    {{ $order->status === 'dibatalkan' ? 'cancelled' : '' }}
                                    {{ $order->status === 'selesai' ? 'paid' : '' }}">

                                    {{ ucfirst($order->status) }}

                                </span>
                            </td>

                            <td>

                                @if($order->status === 'dibatalkan')

                                    <span class="disabled-text">
                                        Dibatalkan
                                    </span>

                                @elseif(in_array($order->status_pembayaran, ['dibayar', 'lunas']))

                                    <span class="verified">
                                        ✓ Terverifikasi
                                    </span>

                                @elseif($order->sumber_pesanan === 'online')

                                    <span class="waiting">
                                        Menunggu verifikasi Admin
                                    </span>

                                @elseif(
                                    $order->sumber_pesanan === 'offline' &&
                                    in_array($order->metode_pembayaran, ['Transfer', 'QRIS'])
                                )

                                    <form method="POST"
                                          action="{{ route('cashier.orders.verify', $order->id) }}"
                                          onsubmit="return confirm('Yakin ingin memverifikasi pembayaran pesanan ini?')">

                                        @csrf

                                        <button type="submit" class="verify-btn">
                                            Verifikasi
                                        </button>

                                    </form>

                                @else

                                    <span class="disabled-text">
                                        Tidak tersedia
                                    </span>

                                @endif

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada pesanan masuk.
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