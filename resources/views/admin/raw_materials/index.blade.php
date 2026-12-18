<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan Baku | QILMA COFFEE</title>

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

        /* AREA KONTEN UTAMA */
        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            padding: 18px 22px;
        }

        /* HEADER */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .topbar h1 {
            color: #183d2b;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .topbar p {
            color: #888;
            font-size: 11px;
        }

        .btn-add {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #28583e;
        }

        /* NOTIFIKASI */
        .message {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .success {
            background: #e4f2e9;
            color: #216438;
        }

        .error {
            background: #fde8e8;
            color: #a83232;
        }

        /* KARTU STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .stat-card {
            padding: 17px;
            border-radius: 11px;
            border-left: 4px solid #183d2b;
            min-width: 0;
        }

        .stat-card.green {
            background: #e4f2e9;
        }

        .stat-card.blue {
            background: #e7edf5;
        }

        .stat-card.gold {
            background: #f8f0d8;
        }

        .stat-card.red {
            background: #f9e6e4;
        }

        .stat-card p {
            color: #777;
            font-size: 11px;
            margin-bottom: 9px;
        }

        .stat-card h2 {
            color: #183d2b;
            font-size: 23px;
        }

        /* TABEL */
        .card {
            background: white;
            padding: 18px;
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
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }

        th {
            background: #183d2b;
            color: white;
            font-weight: bold;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbf8;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        .aman {
            background: #e0f3e5;
            color: #216438;
        }

        .menipis {
            background: #fff2d6;
            color: #9a6500;
        }

        .habis {
            background: #fde4e4;
            color: #c62828;
        }

        /* TOMBOL AKSI */
        .btn {
            display: inline-block;
            padding: 7px 10px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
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

        .btn:hover {
            opacity: .8;
        }

        .action-form {
            display: inline;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 25px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .main {
                padding: 16px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 180px;
                width: calc(100% - 180px);
                padding: 14px;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }

        @media (max-width: 480px) {
            .main {
                margin-left: 0;
                width: 100%;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat-card {
                padding: 13px;
            }

            .stat-card h2 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

{{-- SIDEBAR ADMIN --}}
@include('partials.sidebar')

<main class="main">

    {{-- HEADER --}}
    <div class="topbar">
        <div>
            <h1>Stok Bahan Baku</h1>
            <p>QILMA COFFEE | Manajemen Persediaan Bahan Baku</p>
        </div>

        <a href="{{ route('raw-materials.create') }}" class="btn-add">
            + Tambah Bahan
        </a>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="message error">
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK STOK --}}
    <section class="stats">

        <div class="stat-card green">
            <p>📦 Total Jenis Bahan</p>
            <h2>{{ $totalMaterials }}</h2>
        </div>

        <div class="stat-card blue">
            <p>✅ Stok Aman</p>
            <h2>{{ $totalSafe }}</h2>
        </div>

        <div class="stat-card gold">
            <p>⚠️ Stok Menipis</p>
            <h2>{{ $totalLow }}</h2>
        </div>

        <div class="stat-card red">
            <p>❌ Stok Habis</p>
            <h2>{{ $totalEmpty }}</h2>
        </div>

    </section>

    {{-- DAFTAR BAHAN BAKU --}}
    <section class="card">

        <h3>📋 Daftar Persediaan Bahan Baku</h3>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Stok Minimum</th>
                        <th>Harga Beli</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rawMaterials as $material)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $material->nama_bahan }}</strong>
                            </td>

                            <td>{{ $material->kategori ?? '-' }}</td>

                            <td>
                                {{ number_format((float)$material->stok, 2, ',', '.') }}
                            </td>

                            <td>{{ $material->satuan }}</td>

                            <td>
                                {{ number_format((float)$material->stok_minimum, 2, ',', '.') }}
                            </td>

                            <td>
                                @if($material->harga_beli !== null)
                                    Rp {{ number_format($material->harga_beli, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($material->status == 'Aman')
                                    <span class="status aman">Aman</span>
                                @elseif($material->status == 'Menipis')
                                    <span class="status menipis">Menipis</span>
                                @else
                                    <span class="status habis">Habis</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('raw-materials.edit', $material->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('raw-materials.destroy', $material->id) }}"
                                      method="POST"
                                      class="action-form"
                                      onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">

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
                            <td colspan="9" class="empty">
                                Belum ada data bahan baku.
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