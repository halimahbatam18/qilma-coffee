<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengeluaran | QILMA COFFEE</title>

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

        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
            padding: 35px;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            color: #183d2b;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .header p {
            color: #777;
            font-size: 15px;
            line-height: 1.6;
        }

        /* FILTER */
        .filter-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .filter-card h2 {
            color: #183d2b;
            font-size: 19px;
            margin-bottom: 18px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 190px;
        }

        .filter-field label {
            font-size: 13px;
            font-weight: bold;
            color: #555;
        }

        .filter-field select,
        .filter-field input {
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        .btn-filter,
        .btn-reset {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-filter {
            background: #183d2b;
            color: white;
        }

        .btn-filter:hover {
            background: #315b43;
        }

        .btn-reset {
            background: #eee;
            color: #333;
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            border-left: 5px solid #183d2b;
        }

        .summary-card p {
            color: #777;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .summary-card h2 {
            color: #183d2b;
            font-size: 27px;
        }

        .section-title {
            color: #183d2b;
            font-size: 21px;
            margin-bottom: 18px;
        }

        /* CATEGORY */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-bottom: 28px;
        }

        .category-card {
            background: white;
            padding: 20px 15px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .category-card .icon {
            font-size: 25px;
            margin-bottom: 12px;
        }

        .category-card p {
            color: #777;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .category-card h3 {
            color: #183d2b;
            font-size: 17px;
        }

        /* CHART */
        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .chart-subtitle {
            color: #888;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 25px;
        }

        .chart-row {
            display: grid;
            grid-template-columns: 115px 1fr 125px;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .chart-label {
            font-size: 13px;
            font-weight: bold;
            color: #444;
        }

        .bar-bg {
            width: 100%;
            height: 13px;
            background: #edf0eb;
            border-radius: 20px;
            overflow: hidden;
        }

        .bar {
            height: 100%;
            background: #315b43;
            border-radius: 20px;
        }

        .chart-value {
            text-align: right;
            font-size: 12px;
            color: #666;
        }

        /* TABLE */
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .card-header h2 {
            color: #183d2b;
            font-size: 21px;
        }

        .btn-add {
            display: inline-block;
            background: #183d2b;
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #315b43;
        }

        .alert {
            background: #e4f3e8;
            color: #216438;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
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
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbf8;
        }

        .btn-edit {
            color: #16733b;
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

        .back {
            display: inline-block;
            margin-top: 22px;
            color: #183d2b;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover,
        .btn-edit:hover,
        .btn-delete:hover {
            opacity: 0.7;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .category-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-field {
                width: 100%;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-card,
            .table-card {
                padding: 18px;
            }

            .chart-row {
                grid-template-columns: 85px 1fr;
                gap: 8px;
            }

            .chart-value {
                grid-column: 2;
                text-align: left;
            }
        }
    </style>
</head>

<body>

    @include('partials.sidebar')

    <main class="main">

        {{-- HEADER --}}
        <div class="header">
            <h1>Data Pengeluaran 💰</h1>
            <p>
                Pantau dan kelola seluruh biaya pembelian bahan baku
                serta kebutuhan operasional QILMA COFFEE.
            </p>
        </div>

        {{-- FILTER PERIODE --}}
        <div class="filter-card">

            <h2>🔎 Filter Pengeluaran</h2>

            <form action="{{ route('expenses.index') }}"
                  method="GET"
                  class="filter-form">

                <div class="filter-field">
                    <label for="period">Pilih Periode</label>

                    <select name="period" id="period"
                            onchange="changeDateInput()">

                        <option value="daily"
                            {{ $period == 'daily' ? 'selected' : '' }}>
                            Harian
                        </option>

                        <option value="weekly"
                            {{ $period == 'weekly' ? 'selected' : '' }}>
                            Mingguan
                        </option>

                        <option value="monthly"
                            {{ $period == 'monthly' ? 'selected' : '' }}>
                            Bulanan
                        </option>

                    </select>
                </div>

                <div class="filter-field">
                    <label for="date">Pilih Tanggal</label>

                    <input
                        type="{{ $period == 'monthly' ? 'month' : 'date' }}"
                        name="date"
                        id="date"
                        value="{{ $period == 'monthly'
                            ? \Carbon\Carbon::parse($selectedDate)->format('Y-m')
                            : \Carbon\Carbon::parse($selectedDate)->format('Y-m-d') }}"
                        required
                    >
                </div>

                <button type="submit" class="btn-filter">
                    Tampilkan
                </button>

                <a href="{{ route('expenses.index') }}" class="btn-reset">
                    Reset
                </a>

            </form>

        </div>

        {{-- SUMMARY --}}
        <div class="summary-grid">

            <div class="summary-card">
                <p>📅 {{ $periodLabel }}</p>

                <h2>
                    Rp {{ number_format($periodExpense, 0, ',', '.') }}
                </h2>
            </div>

            <div class="summary-card">
                <p>💰 Total Seluruh Pengeluaran</p>

                <h2>
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </h2>
            </div>

        </div>

        {{-- CATEGORY --}}
        <h2 class="section-title">
            Pengeluaran Berdasarkan Kategori
        </h2>

        @php
            $categories = [
                'Bahan Baku' => '☕',
                'Operasional' => '🏪',
                'Peralatan' => '⚙️',
                'Packaging' => '📦',
                'Lainnya' => '📝'
            ];

            $maxCategoryTotal = max(
                1,
                (float) $categoryTotals->max()
            );
        @endphp

        <div class="category-grid">

            @foreach($categories as $category => $icon)

                <div class="category-card">

                    <div class="icon">{{ $icon }}</div>

                    <p>{{ $category }}</p>

                    <h3>
                        Rp {{ number_format(
                            $categoryTotals->get($category, 0),
                            0, ',', '.'
                        ) }}
                    </h3>

                </div>

            @endforeach

        </div>

        {{-- CHART --}}
        <div class="chart-card">

            <h2 class="section-title">
                📊 Grafik {{ $periodLabel }}
            </h2>

            <p class="chart-subtitle">
                Perbandingan biaya berdasarkan kategori.
            </p>

            @foreach($categories as $category => $icon)

                @php
                    $amount = (float) $categoryTotals->get($category, 0);
                    $percentage = ($amount / $maxCategoryTotal) * 100;
                @endphp

                <div class="chart-row">

                    <div class="chart-label">
                        {{ $category }}
                    </div>

                    <div class="bar-bg">
                        <div class="bar"
                             style="width: {{ $percentage }}%;">
                        </div>
                    </div>

                    <div class="chart-value">
                        Rp {{ number_format($amount, 0, ',', '.') }}
                    </div>

                </div>

            @endforeach

        </div>

        {{-- TABLE --}}
        <div class="table-card">

            <div class="card-header">

                <h2>📋 Riwayat Pengeluaran</h2>

                <a href="{{ route('expenses.create') }}" class="btn-add">
                    + Tambah Pengeluaran
                </a>

            </div>

            @if(session('success'))
                <div class="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang / Kebutuhan</th>
                            <th>Kategori</th>
                            <th>Jumlah Biaya</th>
                            <th>Tanggal Pembelian</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($expenses as $expense)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $expense->nama_pengeluaran }}
                                </td>

                                <td>
                                    {{ $expense->kategori }}
                                </td>

                                <td>
                                    Rp {{ number_format(
                                        $expense->jumlah, 0, ',', '.'
                                    ) }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse(
                                        $expense->tanggal
                                    )->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $expense->keterangan ?? '-' }}
                                </td>

                                <td>

                                    <a class="btn-edit"
                                       href="{{ route('expenses.edit', $expense->id) }}">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('expenses.destroy', $expense->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">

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
                                    Belum ada data pengeluaran pada periode ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <a href="{{ route('dashboard') }}" class="back">
                ← Kembali ke Dashboard
            </a>

        </div>

    </main>

    <script>
        function changeDateInput() {
            const period = document.getElementById('period').value;
            const dateInput = document.getElementById('date');

            if (period === 'monthly') {
                dateInput.type = 'month';
                dateInput.value = dateInput.value.substring(0, 7);
            } else {
                dateInput.type = 'date';

                if (dateInput.value.length === 7) {
                    dateInput.value = dateInput.value + '-01';
                }
            }
        }
    </script>

</body>
</html>