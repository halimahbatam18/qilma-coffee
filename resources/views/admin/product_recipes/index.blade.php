<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Produk | QILMA COFFEE</title>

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
            font-size: 12px;
        }

        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            padding: 22px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        h1 {
            color: #183d2b;
            font-size: 25px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: #888;
            font-size: 11px;
        }

        .btn-add {
            background: #183d2b;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #28583e;
        }

        .message {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #e4f2e9;
            color: #216438;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 18px;
            border-radius: 10px;
            border-left: 4px solid #183d2b;
        }

        .stat-card p {
            color: #888;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            color: #183d2b;
            font-size: 23px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 11px;
            box-shadow: 0 3px 12px rgba(0,0,0,.035);
            overflow: hidden;
        }

        .card h3 {
            color: #183d2b;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #183d2b;
            color: white;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbf8;
        }

        .btn {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 10px;
            font-weight: bold;
        }

        .btn-edit {
            background: #e7edf5;
            color: #315b7d;
            margin-right: 4px;
        }

        .btn-delete {
            background: #fde8e8;
            color: #b52d2d;
        }

        .action-form {
            display: inline;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 30px;
        }

        @media(max-width: 768px) {
            .main {
                margin-left: 180px;
                width: calc(100% - 180px);
                padding: 14px;
            }
        }

        @media(max-width: 480px) {
            .main {
                margin-left: 0;
                width: 100%;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@include('partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <h1>Resep Produk</h1>
            <p class="subtitle">
                QILMA COFFEE | Pengaturan Komposisi Bahan Baku
            </p>
        </div>

        <a href="{{ route('product-recipes.create') }}" class="btn-add">
            + Tambah Resep
        </a>
    </div>

    @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <p>📋 Total Komposisi Resep</p>
            <h2>{{ $totalRecipes }}</h2>
        </div>

        <div class="stat-card">
            <p>☕ Produk Memiliki Resep</p>
            <h2>{{ $totalProducts }}</h2>
        </div>
    </section>

    <section class="card">

        <h3>Daftar Komposisi Resep Produk</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Bahan Baku</th>
                        <th>Jumlah Kebutuhan</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recipes as $recipe)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $recipe->product->nama_produk ?? '-' }}
                            </td>

                            <td>
                                {{ $recipe->rawMaterial->nama_bahan ?? '-' }}
                            </td>

                            <td>
                                {{ number_format((float)$recipe->jumlah, 2, ',', '.') }}
                            </td>

                            <td>
                                {{ $recipe->rawMaterial->satuan ?? '-' }}
                            </td>

                            <td>
                                <a href="{{ route('product-recipes.edit', $recipe->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('product-recipes.destroy', $recipe->id) }}"
                                      method="POST"
                                      class="action-form"
                                      onsubmit="return confirm('Yakin ingin menghapus resep ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada resep produk.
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