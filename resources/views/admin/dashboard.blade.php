<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | QILMA COFFEE</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            padding: 18px 22px;
        }

        /* HEADER */
        .topbar {
            margin-bottom: 16px;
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

        .welcome {
            margin-bottom: 15px;
        }

        .welcome h2 {
            font-size: 17px;
            margin-bottom: 5px;
        }

        .welcome p {
            color: #888;
            font-size: 11px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 15px;
        }

        .stat-card {
            padding: 15px;
            border-radius: 11px;
            border-left: 4px solid #183d2b;
            min-width: 0;
        }

        .stat-card.green { background: #e4f2e9; }
        .stat-card.gold { background: #f8f0d8; }
        .stat-card.blue { background: #e7edf5; }
        .stat-card.red { background: #f9e6e4; }

        .stat-card p {
            color: #777;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .stat-card h2 {
            color: #183d2b;
            font-size: 19px;
            overflow-wrap: anywhere;
        }

        .stat-card small {
            display: block;
            color: #888;
            font-size: 10px;
            margin-top: 6px;
            line-height: 1.4;
        }

        /* GRID UTAMA */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr;
            gap: 13px;
            margin-bottom: 13px;
        }

        /* GRID BAGIAN BAWAH */
        .bottom-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 16px;
            border-radius: 11px;
            box-shadow: 0 3px 12px rgba(0,0,0,.035);
            min-width: 0;
            overflow: hidden;
        }

        .card h3 {
            color: #183d2b;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .chart-container {
            position: relative;
            height: 185px;
            width: 100%;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 260px;
        }

        th, td {
            padding: 9px 7px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 10px;
        }

        th {
            background: #f1f3ef;
            color: #183d2b;
            font-weight: bold;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #fafbf8;
        }

        .empty {
            text-align: center;
            color: #999;
            padding: 18px;
        }

        /* STATUS STOK */
        .status {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 15px;
            font-size: 9px;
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

        /* KATEGORI */
        .category-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 9px 0;
            border-bottom: 1px solid #eee;
            font-size: 10px;
        }

        .category-row strong {
            color: #183d2b;
            text-align: right;
        }

        /* JAM RAMAI */
        .peak-box {
            background: #f8f0d8;
            padding: 18px 10px;
            border-radius: 9px;
            text-align: center;
            margin-bottom: 12px;
        }

        .peak-box p {
            color: #777;
            font-size: 10px;
        }

        .peak-box h2 {
            font-size: 23px;
            color: #183d2b;
            margin: 10px 0;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 10px;
        }

        .summary-line strong {
            text-align: right;
        }

        .profit-box {
            background: #f8f0d8;
            padding: 13px;
            border-radius: 9px;
            margin-top: 12px;
        }

        .profit-box p {
            font-size: 11px;
        }

        .profit-box h2 {
            color: #183d2b;
            font-size: 19px;
            margin: 8px 0 4px;
            overflow-wrap: anywhere;
        }

        .profit-box small {
            color: #777;
            font-size: 9px;
        }

        /* LINK */
        .more-link {
            display: inline-block;
            margin-top: 11px;
            color: #183d2b;
            text-decoration: none;
            font-size: 10px;
            font-weight: bold;
        }

        .more-link:hover {
            color: #c49a43;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .main {
                padding: 16px;
            }

            .dashboard-grid,
            .bottom-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .main {
                margin-left: 180px;
                width: calc(100% - 180px);
                padding: 14px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid,
            .bottom-grid {
                grid-template-columns: 1fr;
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
                grid-template-columns: 1fr;
            }
        }

        /* LAPTOP DENGAN LAYAR PENDEK */
        @media (min-width: 1101px) and (max-height: 800px) {
            .main {
                padding-top: 13px;
                padding-bottom: 13px;
            }

            .topbar {
                margin-bottom: 10px;
            }

            .welcome {
                margin-bottom: 10px;
            }

            .stats {
                margin-bottom: 10px;
            }

            .dashboard-grid {
                margin-bottom: 10px;
            }

            .chart-container {
                height: 155px;
            }

            .card {
                padding: 13px;
            }
        }
    </style>
</head>

<body>

@include('partials.sidebar')

<main class="main">

    <!-- HEADER -->
    <div class="topbar">
        <h1>Dashboard Admin</h1>
        <p>QILMA COFFEE | Manajemen Operasional & Penjualan</p>
    </div>

    <div class="welcome">
        <h2>Selamat Datang di QILMA COFFEE! 👋</h2>
        <p>Berikut ringkasan performa usaha coffee shop hari ini.</p>
    </div>

    <!-- STATISTIK -->
    <section class="stats">

        <div class="stat-card green">
            <p>💰 Total Pendapatan</p>
            <h2>Rp {{ number_format($totalIncome, 0, ',', '.') }}</h2>
            <small>Pendapatan pesanan yang sudah dibayar</small>
        </div>

        <div class="stat-card gold">
            <p>📊 Laba Bersih</p>
            <h2>Rp {{ number_format($netProfit, 0, ',', '.') }}</h2>
            <small>Pendapatan dikurangi pengeluaran</small>
        </div>

        <div class="stat-card blue">
            <p>📋 Jumlah Pesanan</p>
            <h2>{{ $totalOrders }}</h2>
            <small>{{ $pendingOrders }} pesanan menunggu</small>
        </div>

        <div class="stat-card red">
            <p>👥 Pelanggan Aktif</p>
            <h2>{{ $totalCustomers }}</h2>
            <small>Total pelanggan terdaftar</small>
        </div>

    </section>


    <!-- BARIS PERTAMA -->
    <section class="dashboard-grid">

        <!-- TREN PENJUALAN -->
        <div class="card">
            <h3>📈 Tren Penjualan</h3>

            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- PENJUALAN PER KATEGORI -->
        <div class="card">
            <h3>📊 Penjualan per Kategori</h3>

            <div class="chart-container">
                <canvas id="categoryChart"></canvas>
            </div>

            @forelse($categoryPercentages as $category)
                <div class="category-row">
                    <span>{{ $category->kategori }}</span>

                    <strong>
                        {{ $category->total_terjual }} terjual
                        ({{ $category->persentase }}%)
                    </strong>
                </div>
            @empty
                <p class="empty">Belum ada data penjualan.</p>
            @endforelse
        </div>

        <!-- PESANAN TERBARU -->
        <div class="card">
            <h3>📋 Pesanan Terbaru</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor Pesanan</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($latestOrders as $order)
                            <tr>
                                <td>
                                    {{ $order->nomor_pesanan ?? 'Pesanan #'.$order->id }}
                                </td>

                                <td>
                                    Rp {{ number_format($order->total_harga ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="empty">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('orders.index') }}" class="more-link">
                Lihat semua pesanan →
            </a>
        </div>

    </section>


    <!-- BARIS KEDUA -->
    <section class="bottom-grid">

        <!-- STOK BAHAN BAKU -->
        <div class="card">
            <h3>📦 Stok Bahan Baku</h3>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rawMaterials as $material)
                            <tr>
                                <td>{{ $material->nama_bahan }}</td>

                                <td>
                                    {{ number_format((float) $material->stok, 2, ',', '.') }}
                                    {{ $material->satuan }}
                                </td>

                                <td>
                                    <span class="status {{ strtolower($material->status) }}">
                                        {{ $material->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty">
                                    Belum ada data stok bahan baku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <a href="{{ route('raw-materials.index') }}" class="more-link">
                Kelola stok →
            </a>
        </div>


        <!-- JAM RAMAI -->
        <div class="card">
            <h3>⏰ Jam Ramai</h3>

            <div class="peak-box">
                <p>Jam dengan pesanan terbanyak</p>

                <h2>{{ $peakHourText }}</h2>

                <p>{{ $peakHourTotal }} pesanan</p>
            </div>

            <div class="summary-line">
                <span>Total Pendapatan</span>

                <strong>
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </strong>
            </div>

            <div class="summary-line">
                <span>Total Pengeluaran</span>

                <strong>
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </strong>
            </div>

            <div class="profit-box">
                <p>Keuntungan Bersih</p>

                <h2>
                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                </h2>

                <small>Pendapatan dikurangi pengeluaran</small>
            </div>
        </div>

    </section>

</main>


<!-- GRAFIK -->
<script>
    const salesLabels = @json($labels);
    const incomeValues = @json($incomeData);
    const expenseValues = @json($expenseData);

    new Chart(document.getElementById('salesChart'), {
        type: 'line',

        data: {
            labels: salesLabels,

            datasets: [
                {
                    label: 'Pendapatan',
                    data: incomeValues,
                    borderColor: '#315b43',
                    backgroundColor: 'rgba(49,91,67,0.12)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Pengeluaran',
                    data: expenseValues,
                    borderColor: '#c5a46d',
                    backgroundColor: 'rgba(197,164,109,0.1)',
                    tension: 0.4,
                    fill: false
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    labels: {
                        boxWidth: 10,
                        font: { size: 9 }
                    }
                }
            },

            scales: {
                x: {
                    ticks: { font: { size: 9 } }
                },

                y: {
                    ticks: { font: { size: 9 } }
                }
            }
        }
    });


    const categoryLabels = @json($categoryLabels);
    const categoryValues = @json($categoryValues);

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',

        data: {
            labels: categoryLabels,

            datasets: [{
                data: categoryValues,

                backgroundColor: [
                    '#315b43',
                    '#c5a46d',
                    '#9baf9e',
                    '#d9c9a3'
                ],

                borderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        boxWidth: 9,
                        padding: 9,
                        font: { size: 9 }
                    }
                }
            }
        }
    });
</script>

</body>
</html>