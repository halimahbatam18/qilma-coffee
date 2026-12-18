<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan | QILMA COFFEE</title>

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
            letter-spacing: 1px;
        }

        .subtitle {
            text-align: center;
            font-size: 12px;
            color: #d5dfd7;
            margin: 10px 0 40px;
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
            font-size: 29px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
        }

        .card {
            background: white;
            max-width: 750px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card h2 {
            color: #183d2b;
            margin-bottom: 10px;
        }

        .description {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #183d2b;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .alert {
            background: #fdeaea;
            color: #c62828;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-update {
            background: #183d2b;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-update:hover {
            background: #315b43;
        }

        .btn-back {
            background: #eee;
            color: #333;
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 7px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 180px;
            }

            .main {
                margin-left: 180px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">QILMA COFFEE</div>
    <div class="subtitle">ADMIN PANEL</div>

    <nav class="menu">
        <a href="{{ route('dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('products.index') }}">☕ Produk</a>
        <a href="{{ route('orders.index') }}">📋 Pesanan</a>
        <a href="{{ route('customers.index') }}" class="active">👥 Pelanggan</a>
        <a href="{{ route('expenses.index') }}">💰 Pengeluaran</a>
    </nav>
</aside>

<main class="main">

    <div class="header">
        <h1>Edit Pelanggan ✏️</h1>
        <p>Perbarui informasi pelanggan QILMA COFFEE.</p>
    </div>

    <div class="card">

        <h2>Formulir Edit Pelanggan</h2>
        <p class="description">Silakan perbarui data pelanggan di bawah ini.</p>

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Pelanggan *</label>
            <input
                type="text"
                name="nama_pelanggan"
                value="{{ old('nama_pelanggan', $customer->nama_pelanggan) }}"
                placeholder="Masukkan nama pelanggan"
                required
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $customer->email) }}"
                placeholder="Contoh: pelanggan@email.com"
            >

            <label>Nomor HP</label>
            <input
                type="text"
                name="nomor_hp"
                value="{{ old('nomor_hp', $customer->nomor_hp) }}"
                placeholder="Contoh: 081234567890"
            >

            <label>Alamat</label>
            <textarea
                name="alamat"
                placeholder="Masukkan alamat pelanggan"
            >{{ old('alamat', $customer->alamat) }}</textarea>

            <div class="button-group">
                <button type="submit" class="btn-update">
                    Update Pelanggan
                </button>

                <a href="{{ route('customers.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</main>

</body>
</html>