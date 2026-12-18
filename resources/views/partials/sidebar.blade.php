<style>
    .sidebar {
        width: 240px;
        height: 100vh;
        background: linear-gradient(180deg, #183d2b, #0f3021);
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        padding: 35px 20px;
        z-index: 1000;
        overflow-y: auto;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }

    .sidebar .brand {
        text-align: center;
        margin-bottom: 40px;
    }

    .sidebar .brand-icon {
        margin-bottom: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .sidebar .brand-name {
        font-size: 19px;
        font-weight: 700;
        letter-spacing: 1.5px;
        color: #ffffff;
    }

    .sidebar .subtitle {
        text-align: center;
        font-size: 11px;
        color: #d5dfd7;
        margin-top: 9px;
        letter-spacing: 2px;
    }

    .sidebar .menu a {
        display: block;
        color: #eee;
        text-decoration: none;
        padding: 14px 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
    }

    .sidebar .menu a:hover,
    .sidebar .menu a.active {
        background: #315b43;
        color: white;
        transform: translateX(3px);
    }

    .sidebar .logout {
        margin-top: auto;
        padding-top: 25px;
    }

    .sidebar .logout button {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #ffffff40;
        border-radius: 8px;
        background: #315b43;
        color: white;
        font-size: 14px;
        cursor: pointer;
        text-align: left;
        transition: .3s;
    }

    .sidebar .logout button:hover {
        background: #a94442;
        border-color: #a94442;
    }

    @media (max-width: 768px) {
        .sidebar {
            width: 180px;
            padding: 25px 12px;
        }

        .sidebar .brand-name {
            font-size: 15px;
        }

        .sidebar .menu a,
        .sidebar .logout button {
            font-size: 12px;
            padding: 12px 10px;
        }
    }
</style>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <svg viewBox="0 0 64 64" width="42" height="42"
                 fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 23H48L44 52H16L12 23Z"
                      stroke="#E8DFCA" stroke-width="3"
                      stroke-linejoin="round"/>
                <path d="M48 28H52C60 28 60 43 46 43"
                      stroke="#E8DFCA" stroke-width="3"
                      stroke-linecap="round"/>
                <path d="M20 15C16 10 24 8 20 3M32 15C28 10 36 8 32 3M43 15C39 10 47 8 43 3"
                      stroke="#E8DFCA" stroke-width="2.5"
                      stroke-linecap="round"/>
            </svg>
        </div>

        <div class="brand-name">THE COFFEESHOP</div>
        <div class="subtitle">ADMIN PANEL</div>
    </div>

    @if(auth()->check() && auth()->user()->role === 'admin')

        <nav class="menu">

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('products.index') }}"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                ☕ Produk
            </a>

            <a href="{{ route('product-recipes.index') }}"
               class="{{ request()->routeIs('product-recipes.*') ? 'active' : '' }}">
                🧾 Resep Produk
            </a>

            <a href="{{ route('orders.index') }}"
               class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                📋 Pesanan
            </a>

            <a href="{{ route('customers.index') }}"
               class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                👥 Pelanggan
            </a>

            <a href="{{ route('raw-materials.index') }}"
               class="{{ request()->routeIs('raw-materials.*') ? 'active' : '' }}">
                📦 Stok Bahan Baku
            </a>

            <a href="{{ route('expenses.index') }}"
               class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                💰 Pengeluaran
            </a>

        </nav>

    @endif

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                ↪ &nbsp; Logout
            </button>
        </form>
    </div>

</aside>