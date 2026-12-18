<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Transfer | QILMA COFFEE</title>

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

        .container {
            max-width: 650px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 20px;
            margin-bottom: 18px;
        }

        .bank {
            background: #183d2b;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin: 15px 0;
        }

        .bank small {
            color: #e6bd55;
        }

        .rekening {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 12px 0;
        }

        .amount {
            font-size: 27px;
            font-weight: bold;
            color: #183d2b;
            margin-top: 12px;
        }

        .info {
            line-height: 1.8;
            color: #555;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .warning {
            background: #fff3cd;
            color: #664d03;
            padding: 13px;
            border-radius: 8px;
            margin-top: 15px;
            line-height: 1.6;
        }

        .status-box {
            padding: 18px;
            border-radius: 10px;
            margin-top: 20px;
            line-height: 1.7;
            text-align: center;
        }

        .status-waiting {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffe69c;
        }

        .status-paid {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #a3cfbb;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f1aeb5;
        }

        .status-title {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #183d2b;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            margin-top: 18px;
        }

        .btn:hover {
            background: #28583e;
        }

        .btn:disabled {
            background: #888;
            cursor: not-allowed;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #183d2b;
        }

        footer {
            background: #183d2b;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media(max-width: 500px) {
            .container {
                margin: 25px auto;
            }

            .card {
                padding: 22px;
            }

            .rekening {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>QILMA COFFEE</h2>
    <p>Fresh Coffee Everyday</p>
</header>

<div class="container">

    <h1>Pembayaran Transfer</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h2>Detail Pesanan</h2>

        <p><strong>Nomor Pesanan:</strong></p>
        <p>{{ $order->nomor_pesanan }}</p>

        <br>

        <p><strong>Nama Pelanggan:</strong></p>
        <p>{{ $order->nama_pelanggan }}</p>

        <br>

        <p><strong>Total Pembayaran:</strong></p>
        <div class="amount">
            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
        </div>
    </div>

    <div class="card">
        <h2>Transfer ke Rekening Berikut</h2>

        <div class="bank">
            <small>BANK SIMULASI</small>
            <h2 style="margin-top:10px;">QILMA COFFEE</h2>
            <div class="rekening">1234567890</div>
            <p>Nomor Rekening Contoh</p>
        </div>

        <p class="info">
            Silakan transfer sesuai nominal pembayaran di atas.
            Setelah selesai, tekan tombol konfirmasi transfer.
        </p>

        <div class="warning">
            <strong>Perhatian:</strong> Rekening di atas hanya contoh
            untuk simulasi tugas. Ganti dengan rekening usaha yang
            benar sebelum digunakan untuk transaksi sungguhan.
        </div>

        <div id="paymentStatus">

            @if(in_array($order->status_pembayaran, ['dibayar', 'lunas']))

                <div class="status-box status-paid">
                    <div class="status-title">
                        ✓ PEMBAYARAN DITERIMA
                    </div>
                    Pembayaran kamu sudah diverifikasi oleh admin QILMA COFFEE.
                    Pesanan sedang diproses.
                </div>

            @elseif($order->status === 'dibatalkan')

                <div class="status-box status-cancelled">
                    <div class="status-title">
                        PESANAN DIBATALKAN
                    </div>
                    Silakan hubungi admin QILMA COFFEE untuk informasi lebih lanjut.
                </div>

            @elseif($order->konfirmasi_transfer)

                <div class="status-box status-waiting">
                    <div class="status-title">
                        ⏳ MENUNGGU VERIFIKASI ADMIN
                    </div>
                    Konfirmasi transfer berhasil dikirim.
                    Kami sedang menunggu admin memeriksa pembayaran kamu.
                    <p style="margin-top:8px;font-size:13px;">
                        Status akan diperbarui secara otomatis.
                    </p>
                </div>

            @else

                <form action="{{ route('checkout.transfer.confirm', $order->id) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn">
                        Saya Sudah Transfer
                    </button>
                </form>

            @endif

        </div>

        <a href="{{ route('shop') }}" class="back-link">
            Kembali ke Toko
        </a>
    </div>

</div>

<footer>
    <p>© 2026 QILMA COFFEE. Fresh Coffee Everyday.</p>
</footer>

<script>
    const statusUrl = @json(route('checkout.transfer.status', $order->id));
    const statusArea = document.getElementById('paymentStatus');

    let pollingTimer = null;

    async function checkPaymentStatus() {
        try {
            const response = await fetch(statusUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store'
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();

            if (['dibayar', 'lunas'].includes(data.status_pembayaran)) {

                statusArea.innerHTML = `
                    <div class="status-box status-paid">
                        <div class="status-title">
                            ✓ PEMBAYARAN DITERIMA
                        </div>
                        Pembayaran kamu sudah diverifikasi oleh admin
                        QILMA COFFEE. Pesanan sedang diproses.
                    </div>
                `;

                clearInterval(pollingTimer);
                return;
            }

            if (data.status === 'dibatalkan') {

                statusArea.innerHTML = `
                    <div class="status-box status-cancelled">
                        <div class="status-title">
                            PESANAN DIBATALKAN
                        </div>
                        Silakan hubungi admin QILMA COFFEE
                        untuk informasi lebih lanjut.
                    </div>
                `;

                clearInterval(pollingTimer);
            }

        } catch (error) {
            console.log('Gagal memeriksa status pembayaran:', error);
        }
    }

    @if($order->konfirmasi_transfer &&
        !in_array($order->status_pembayaran, ['dibayar', 'lunas']) &&
        $order->status !== 'dibatalkan')

        checkPaymentStatus();
        pollingTimer = setInterval(checkPaymentStatus, 5000);

    @endif
</script>

</body>
</html>