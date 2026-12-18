<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f7f5ef;
            color: #183d2b;
        }

        a {
            text-decoration: none;
        }

        .header {
            background: #183d2b;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
            color: white;
        }

        .brand span {
            color: #e6bd55;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-right a {
            color: white;
            font-size: 12px;
        }

        .logout-button {
            background: #e6bd55;
            color: #183d2b;
            padding: 10px 15px;
            border: none;
            border-radius: 20px;
            font-weight: bold;
            cursor: pointer;
            font-size: 11px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .welcome {
            background: #183d2b;
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 28px;
        }

        .welcome small {
            color: #e6bd55;
            letter-spacing: 2px;
            font-size: 10px;
            font-weight: bold;
        }

        .welcome h1 {
            font-family: Georgia, serif;
            font-size: 29px;
            margin: 12px 0;
        }

        .welcome p {
            font-size: 13px;
            color: #ddd;
            line-height: 1.7;
        }

        .section-title {
            font-family: Georgia, serif;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 35px;
        }

        .summary-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .summary-card small {
            color: #888;
            font-size: 11px;
        }

        .summary-card h2 {
            font-size: 27px;
            margin-top: 12px;
        }

        .summary-card .icon {
            font-size: 22px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 22px;
            align-items: start;
        }

        .profile-card,
        .orders-card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .profile-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #e9e5d7;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .profile-card h3 {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .profile-card p {
            font-size: 12px;
            color: #888;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .profile-divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 18px 0;
        }

        .shop-button {
            display: block;
            text-align: center;
            background: #183d2b;
            color: white;
            padding: 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 20px;
        }

        .orders-card {
            overflow: hidden;
        }

        .orders-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .orders-header h2 {
            font-family: Georgia, serif;
            font-size: 22px;
        }

        .orders-header span {
            font-size: 11px;
            color: #888;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th {
            background: #f4f2eb;
            padding: 13px;
            text-align: left;
            font-size: 11px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            background: #eee;
        }

        .status.selesai {
            background: #d9eddf;
            color: #23623a;
        }

        .status.pending {
            background: #fff0cf;
            color: #946200;
        }

        .status.dibatalkan {
            background: #f8d7da;
            color: #842029;
        }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #888;
            font-size: 12px;
            line-height: 1.8;
        }

        footer {
            background: #183d2b;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            font-size: 11px;
        }

        footer span {
            color: #e6bd55;
        }

        @media(max-width: 800px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .header {
                padding: 15px 5%;
            }

            .brand {
                font-size: 15px;
            }

            .header-right {
                gap: 10px;
            }

            .header-right a {
                font-size: 10px;
            }

            .logout-button {
                padding: 9px 11px;
                font-size: 10px;
            }

            .container {
                margin: 23px auto;
                padding: 0 15px;
            }

            .welcome {
                padding: 23px 18px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .welcome p {
                font-size: 11px;
            }

            .summary {
                gap: 9px;
            }

            .summary-card {
                padding: 14px 10px;
            }

            .summary-card small {
                font-size: 9px;
            }

            .summary-card h2 {
                font-size: 20px;
            }

            .summary-card .icon {
                font-size: 18px;
            }

            .profile-card,
            .orders-card {
                padding: 18px;
            }

            .section-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <a href="{{ route('shop') }}" class="brand">
        QILMA <span>COFFEE</span>
    </a>

    <div class="header-right">
        <a href="{{ route('shop') }}">Shop</a>

        <a href="{{ route('cart.index') }}">🛒 Cart</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>
    </div>

</header>

@php
    $totalOrders = $orders->count();

    $processingOrders = $orders->whereIn('status', [
        'pending',
        'diproses'
    ])->count();

    $completedOrders = $orders->where('status', 'selesai')->count();
@endphp

<main class="container">

    <!-- WELCOME -->
    <section class="welcome">
        <small>CUSTOMER ACCOUNT</small>

        <h1>Welcome, {{ $user->name }}! ☕</h1>

        <p>
            Welcome to your personal dashboard.
            Manage your orders and enjoy your coffee experience
            with QILMA COFFEE.
        </p>
    </section>

    <!-- SUMMARY -->
    <h2 class="section-title">Order Overview</h2>

    <section class="summary">

        <div class="summary-card">
            <div class="icon">🛍️</div>
            <small>Total Orders</small>
            <h2>{{ $totalOrders }}</h2>
        </div>

        <div class="summary-card">
            <div class="icon">⏳</div>
            <small>In Progress</small>
            <h2>{{ $processingOrders }}</h2>
        </div>

        <div class="summary-card">
            <div class="icon">✅</div>
            <small>Completed</small>
            <h2>{{ $completedOrders }}</h2>
        </div>

    </section>

    <!-- PROFILE AND ORDERS -->
    <section class="content-grid">

        <div class="profile-card">

            <h2 class="section-title">My Profile</h2>

            <div class="profile-icon">👤</div>

            <h3>{{ $user->name }}</h3>

            <p>{{ $user->email }}</p>

            <hr class="profile-divider">

            <p>Customer Account</p>

            <a href="{{ route('shop') }}" class="shop-button">
                Browse Our Menu →
            </a>

        </div>

        <div class="orders-card">

            <div class="orders-header">
                <h2>My Recent Orders</h2>
                <span>{{ $totalOrders }} Orders</span>
            </div>

            @if($orders->isEmpty())

                <div class="empty">
                    <h2>☕</h2>
                    <p>
                        You don't have any orders yet.<br>
                        Let's find your favorite menu!
                    </p>

                    <a href="{{ route('shop') }}" class="shop-button">
                        Start Shopping
                    </a>
                </div>

            @else

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($orders as $order)

                                <tr>
                                    <td>
                                        {{ $order->nomor_pesanan }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($order->tanggal_pesanan)->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status {{ $order->status }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $order->status_pembayaran ?? 'belum_dibayar')) }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>

            @endif

        </div>

    </section>

</main>

<footer>
    <p>© 2026 QILMA <span>COFFEE</span>. Fresh Coffee Everyday.</p>
</footer>

</body>
</html>