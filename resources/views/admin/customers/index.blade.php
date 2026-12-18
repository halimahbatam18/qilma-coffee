<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | QILMA COFFEE</title>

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

        /* KONTEN UTAMA */
        .main {
            margin-left: 240px;
            padding: 35px;
            min-height: 100vh;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #183d2b;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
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
        }

        /* BUTTON */
        .btn-add {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-add:hover {
            background: #376b4c;
        }

        /* NOTIFIKASI */
        .alert {
            background: #d8f2e3;
            color: #247447;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #183d2b;
            color: white;
            font-weight: bold;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #faf8f1;
        }

        /* TOTAL PESANAN */
        .total-badge {
            display: inline-block;
            background: #d8f2e3;
            color: #247447;
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* TOMBOL AKSI */
        .btn-history {
            display: inline-block;
            background: #183d2b;
            color: white;
            text-decoration: none;
            padding: 8px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            white-space: nowrap;
        }

        .btn-history:hover {
            background: #376b4c;
        }

        .btn-edit {
            color: #b18432;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }

        .btn-delete {
            color: #c62828;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 30px;
        }

        /* RESPONSIVE */
        @media(max-width: 800px) {
            .main {
                margin-left: 0;
                padding: 20px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVIGASI BERSAMA --}}
    @include('partials.sidebar')

    {{-- KONTEN PELANGGAN --}}
    <main class="main">

        <div class="header">
            <h1>Data Pelanggan 👥</h1>
            <p>Kelola data pelanggan dan pantau riwayat pesanan QILMA COFFEE.</p>
        </div>

        <div class="card">

            <div class="card-header">
                <h2>📋 Daftar Pelanggan</h2>

                <a href="{{ route('customers.create') }}" class="btn-add">
                    + Tambah Pelanggan
                </a>
            </div>

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="alert">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert">
                    {{ session('error') }}
                </div>
            @endif

            {{-- TABEL PELANGGAN --}}
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Email</th>
                            <th>Nomor HP</th>
                            <th>Alamat</th>
                            <th>Total Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $customer->nama_pelanggan }}</td>

                                <td>{{ $customer->email ?? '-' }}</td>

                                <td>{{ $customer->nomor_hp ?? '-' }}</td>

                                <td>{{ $customer->alamat ?? '-' }}</td>

                                <td>
                                    <span class="total-badge">
                                        {{ $customer->total_pesanan }} Pesanan
                                    </span>
                                </td>

                                <td>
                                    <a class="btn-history"
                                       href="{{ route('customers.orders', $customer->id) }}">
                                        Lihat Pesanan
                                    </a>

                                    <br>

                                    <a class="btn-edit"
                                       href="{{ route('customers.edit', $customer->id) }}">
                                        Edit
                                    </a>

                                    <form action="{{ route('customers.destroy', $customer->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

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
                                <td colspan="7" class="empty">
                                    Belum ada data pelanggan.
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