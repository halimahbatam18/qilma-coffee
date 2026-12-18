<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f6f2;
            color: #26342d;
            font-size: 14px;
        }

        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            padding: 32px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #183d2b;
            font-size: 30px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .header p {
            color: #888;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .card-header h2 {
            color: #183d2b;
            font-size: 20px;
            font-weight: 600;
        }

        .btn-add {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: .3s;
        }

        .btn-add:hover {
            background: #315b43;
        }

        .alert {
            background: #e4f3e8;
            color: #216438;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fde4e4;
            color: #c62828;
        }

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
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            font-weight: 400;
        }

        th {
            background: #183d2b;
            color: white;
            font-weight: 600;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbf8;
        }

        .category {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e4f3e8;
            color: #216438;
            font-size: 12px;
        }

        .price {
            color: #183d2b;
            white-space: nowrap;
        }

        .btn-edit {
            color: #16733b;
            text-decoration: none;
            margin-right: 10px;
        }

        .btn-delete {
            color: #c62828;
            border: none;
            background: none;
            cursor: pointer;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .btn-edit:hover,
        .btn-delete:hover {
            opacity: .7;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 30px;
        }

        .back {
            display: inline-block;
            margin-top: 22px;
            color: #183d2b;
            text-decoration: none;
        }

        .back:hover {
            color: #c49a43;
        }

        @media(max-width: 768px) {
            .main {
                margin-left: 180px;
                width: calc(100% - 180px);
                padding: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR BERSAMA --}}
    @include('partials.sidebar')

    <main class="main">

        <div class="header">
            <h1>Data Produk ☕</h1>
            <p>Kelola seluruh menu dan produk QILMA COFFEE.</p>
        </div>

        <section class="card">

            <div class="card-header">
                <h2>📋 Daftar Produk</h2>

                <a href="{{ route('products.create') }}" class="btn-add">
                    + Tambah Produk
                </a>
            </div>

            @if(session('success'))
                <div class="alert">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    Periksa kembali data yang dimasukkan.

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $product->nama_produk }}
                                </td>

                                <td>
                                    <span class="category">
                                        {{ $product->kategori }}
                                    </span>
                                </td>

                                <td class="price">
                                    Rp {{ number_format($product->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $product->deskripsi ?? '-' }}
                                </td>

                                <td>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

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
                                <td colspan="6" class="empty">
                                    Belum ada produk.
                                    Silakan tambahkan produk QILMA COFFEE.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <a href="{{ route('dashboard') }}" class="back">
                ← Kembali ke Dashboard
            </a>

        </section>

    </main>

</body>
</html>