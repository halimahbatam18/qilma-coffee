<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | QILMA COFFEE</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin-bottom: 5px;
        }

        header a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 25px;
            text-align: center;
            font-size: 30px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-top: -15px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        h2 {
            margin-bottom: 20px;
            font-size: 21px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #183d2b;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .item p {
            color: #777;
            margin-top: 6px;
            font-size: 14px;
        }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin-top: 22px;
            color: #183d2b;
        }

        .payment-info {
            display: none;
            background: #f5f5f0;
            border-left: 4px solid #e6bd55;
            padding: 15px;
            border-radius: 7px;
            margin-top: 15px;
            line-height: 1.6;
            color: #555;
        }

        .btn {
            display: block;
            width: 100%;
            background: #183d2b;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 25px;
            transition: .3s;
        }

        .btn:hover {
            background: #28583e;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 15px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error p {
            margin: 5px 0;
        }

        footer {
            background: #183d2b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media(max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .card {
                padding: 20px;
            }

            h1 {
                font-size: 25px;
            }

            .item {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<header>
    <div>
        <h2>QILMA COFFEE</h2>
        <small>Fresh Coffee Everyday</small>
    </div>

    <a href="{{ route('cart.index') }}">
        ← Kembali ke Keranjang
    </a>
</header>

<div class="container">

    <h1>Checkout Pesanan</h1>
    <p class="subtitle">Lengkapi data untuk menyelesaikan pesananmu.</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- RINGKASAN PESANAN -->
    <div class="card">
        <h2>Ringkasan Pesanan</h2>

        @foreach($items as $item)
            <div class="item">
                <div>
                    <strong>
                        {{ $item['product']->nama_produk }}
                    </strong>

                    <p>
                        {{ $item['quantity'] }} x
                        Rp {{ number_format($item['product']->harga, 0, ',', '.') }}
                    </p>
                </div>

                <strong>
                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                </strong>
            </div>
        @endforeach

        <div class="total">
            Total: Rp {{ number_format($total, 0, ',', '.') }}
        </div>
    </div>

    <!-- FORM CHECKOUT -->
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <!-- DATA PELANGGAN -->
        <div class="card">
            <h2>Data Pelanggan</h2>

            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama_pelanggan"
                value="{{ old('nama_pelanggan') }}"
                placeholder="Masukkan nama lengkap"
                required
            >

            <label>Nomor HP</label>
            <input
                type="text"
                name="nomor_hp"
                value="{{ old('nomor_hp') }}"
                placeholder="Contoh: 081234567890"
                required
            >

            <label>Email (Opsional)</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
            >

            <label>Alamat</label>
            <textarea
                name="alamat"
                placeholder="Masukkan alamat lengkap"
                required>{{ old('alamat') }}</textarea>
        </div>

        <!-- METODE PEMBAYARAN -->
        <div class="card">
            <h2>Metode Pembayaran</h2>

            <label>Pilih Pembayaran</label>

            <select name="metode_pembayaran" id="metode_pembayaran" required>
                <option value="">-- Pilih Pembayaran --</option>

                <option value="Cash"
                    {{ old('metode_pembayaran') == 'Cash' ? 'selected' : '' }}>
                    Cash
                </option>

                <option value="Transfer"
                    {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>
                    Transfer Bank
                </option>

                <option value="QRIS"
                    {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>
                    QRIS
                </option>
            </select>

            <div class="payment-info" id="cashInfo">
                <strong>Pembayaran Cash</strong>
                <p>Silakan lakukan pembayaran langsung di kasir QILMA COFFEE.</p>
            </div>

            <div class="payment-info" id="transferInfo">
                <strong>Transfer Bank</strong>
                <p>
                    Setelah membuat pesanan, kamu akan diarahkan ke halaman
                    instruksi transfer dan mendapatkan informasi rekening.
                </p>
            </div>

            <div class="payment-info" id="qrisInfo">
                <strong>Pembayaran QRIS</strong>
                <p>
                    Ikuti instruksi pembayaran QRIS yang tersedia
                    setelah pesanan dibuat.
                </p>
            </div>

            <button type="submit" class="btn">
                Buat Pesanan
            </button>
        </div>

    </form>

</div>

<footer>
    <p>© 2026 QILMA COFFEE. Fresh Coffee Everyday.</p>
</footer>

<script>
    const paymentSelect = document.getElementById('metode_pembayaran');

    const cashInfo = document.getElementById('cashInfo');
    const transferInfo = document.getElementById('transferInfo');
    const qrisInfo = document.getElementById('qrisInfo');

    function updatePaymentInfo() {
        cashInfo.style.display = 'none';
        transferInfo.style.display = 'none';
        qrisInfo.style.display = 'none';

        if (paymentSelect.value === 'Cash') {
            cashInfo.style.display = 'block';
        }

        if (paymentSelect.value === 'Transfer') {
            transferInfo.style.display = 'block';
        }

        if (paymentSelect.value === 'QRIS') {
            qrisInfo.style.display = 'block';
        }
    }

    paymentSelect.addEventListener('change', updatePaymentInfo);

    updatePaymentInfo();
</script>

</body>
</html>