<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f0;
            color: #26352b;
        }

        .main {
            margin-left: 240px;
            padding: 35px;
            min-height: 100vh;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 27px;
            margin-bottom: 8px;
            color: #183d2b;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .content-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .content-top h2 {
            font-size: 20px;
            color: #183d2b;
        }

        .btn-add {
            background: #183d2b;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn-add:hover {
            background: #376b4c;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1550px;
        }

        th {
            background: #183d2b;
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            vertical-align: top;
        }

        tr:hover td {
            background: #faf8f1;
        }

        .product-list {
            min-width: 190px;
            line-height: 1.8;
        }

        .product-item {
            padding: 7px 0;
            border-bottom: 1px dashed #eee;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-name {
            font-weight: bold;
            color: #183d2b;
        }

        .product-detail {
            color: #777;
            font-size: 12px;
            margin-top: 3px;
        }

        .total-price {
            color: #183d2b;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .pending,
        .belum_dibayar {
            background: #fff0c2;
            color: #98700b;
        }

        .diproses {
            background: #dcecff;
            color: #2863a5;
        }

        .selesai,
        .dibayar,
        .lunas {
            background: #d8f2e3;
            color: #247447;
        }

        .dibatalkan {
            background: #fde1e1;
            color: #b33a3a;
        }

        .btn-edit,
        .btn-delete,
        .btn-verify {
            display: inline-block;
            border: none;
            padding: 9px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
            margin: 2px;
        }

        .btn-edit {
            background: #c49a43;
        }

        .btn-delete {
            background: #c94b4b;
        }

        .btn-verify {
            background: #247447;
        }

        .btn-verify:hover {
            background: #183d2b;
        }

        .btn-edit:hover {
            background: #a78032;
        }

        .btn-delete:hover {
            background: #a93434;
        }

        .notice {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #d8f2e3;
            color: #247447;
        }

        .error {
            background: #fde1e1;
            color: #b33a3a;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        .verified-text {
            color: #247447;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        @media(max-width: 800px) {
            .main {
                margin-left: 180px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@include('partials.sidebar')

<div class="main">

    <div class="header">
        <h1>Data Pesanan 🧾</h1>
        <p>Kelola pesanan dan verifikasi pembayaran pelanggan QILMA COFFEE.</p>
    </div>

    <div class="content">

        @if(session('success'))
            <div class="notice success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="notice error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="notice error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="content-top">
            <h2>📋 Daftar Pesanan</h2>

            <a href="{{ route('orders.create') }}" class="btn-add">
                + Tambah Pesanan
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Nama Produk Dibeli</th>
                        <th>Jumlah Produk</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal Produk</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)

                        @php
                            $statusBayar = $order->status_pembayaran ?? 'belum_dibayar';
                            $totalJumlah = $order->items->sum('jumlah');
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $order->nomor_pesanan }}</td>

                            <td>{{ $order->nama_pelanggan }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($order->tanggal_pesanan)->format('d/m/Y H:i') }}
                            </td>

                            {{-- NAMA PRODUK --}}
                            <td>
                                <div class="product-list">
                                    @forelse($order->items as $item)
                                        <div class="product-item">
                                            <div class="product-name">
                                                {{ $item->nama_produk ?? $item->product?->nama_produk ?? 'Produk' }}
                                            </div>
                                        </div>
                                    @empty
                                        <span>-</span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- JUMLAH PRODUK --}}
                            <td>
                                <div class="product-list">
                                    @forelse($order->items as $item)
                                        <div class="product-item">
                                            {{ $item->jumlah }} pcs
                                        </div>
                                    @empty
                                        -
                                    @endforelse

                                    @if($order->items->isNotEmpty())
                                        <strong>Total: {{ $totalJumlah }} pcs</strong>
                                    @endif
                                </div>
                            </td>

                            {{-- HARGA SATUAN --}}
                            <td>
                                <div class="product-list">
                                    @forelse($order->items as $item)
                                        <div class="product-item">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </div>
                                    @empty
                                        -
                                    @endforelse
                                </div>
                            </td>

                            {{-- SUBTOTAL --}}
                            <td>
                                <div class="product-list">
                                    @forelse($order->items as $item)
                                        <div class="product-item">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </div>
                                    @empty
                                        -
                                    @endforelse
                                </div>
                            </td>

                            {{-- TOTAL PEMBAYARAN --}}
                            <td class="total-price">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $order->metode_pembayaran ?? '-' }}
                            </td>

                            <td>
                                <span class="status {{ strtolower($order->status) }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <span class="status {{ strtolower($statusBayar) }}">
                                    {{ ucfirst(str_replace('_', ' ', $statusBayar)) }}
                                </span>
                            </td>

                            {{-- AKSI --}}
<td>
    <a href="{{ route('orders.edit', $order->id) }}"
       class="btn-edit">
        Edit
    </a>

    {{-- VERIFIKASI ONLINE OLEH ADMIN --}}
    @if(
        $order->sumber_pesanan === 'online' &&
        in_array($order->metode_pembayaran, ['QRIS', 'Transfer']) &&
        !in_array($statusBayar, ['dibayar', 'lunas']) &&
        $order->status !== 'dibatalkan'
    )
        <form action="{{ route('orders.verifyPayment', $order->id) }}"
              method="POST"
              style="display:inline;"
              onsubmit="return confirm('Apakah kamu yakin sudah menerima pembayaran pesanan ini?')">
            @csrf

            <button type="submit" class="btn-verify">
                ✓ Verifikasi
            </button>
        </form>

    {{-- OFFLINE BELUM DIBAYAR: MENUNGGU KASIR --}}
    @elseif(
        $order->sumber_pesanan === 'offline' &&
        !in_array($statusBayar, ['dibayar', 'lunas']) &&
        $order->status !== 'dibatalkan'
    )
        <span class="verified-text" style="color:#98700b;">
            Menunggu Verifikasi Kasir
        </span>

    {{-- SUDAH DIBAYAR --}}
    @elseif(in_array($statusBayar, ['dibayar', 'lunas']))
        <span class="verified-text">
            ✓ Terverifikasi
        </span>
    @endif

    <form action="{{ route('orders.destroy', $order->id) }}"
          method="POST"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn-delete">
            Hapus
        </button>
    </form>
</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="13" class="empty">
                                Belum ada pesanan.
                                Silakan tambahkan pesanan baru.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>