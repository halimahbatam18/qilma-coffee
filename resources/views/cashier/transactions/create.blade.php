<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru | QILMA COFFEE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif !important;
            font-weight: 400 !important;
        }

        body {
            background: #f7f6f1;
            color: #252525;
            font-size: 14px;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: #183d2b;
            color: white;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .brand {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #ffffff30;
        }

        .brand h2 {
            font-size: 23px;
            letter-spacing: 2px;
        }

        .brand p {
            color: #d6dfd7;
            font-size: 11px;
            margin-top: 7px;
        }

        .menu-title {
            color: #c9d5cb;
            font-size: 12px;
            margin: 25px 10px 12px;
        }

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #e8e1d0;
            color: #183d2b;
        }

        .logout {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout button {
            width: 100%;
            padding: 13px;
            background: #315b42;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            color: #183d2b;
            font-size: 22px;
        }

        .user {
            background: white;
            padding: 12px 18px;
            border-radius: 9px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            color: #183d2b;
            margin-bottom: 7px;
            font-size: 27px;
        }

        .page-title p {
            color: #777;
        }

        .pos-layout {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .panel {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 12px #00000008;
        }

        .panel h3 {
            color: #183d2b;
            margin-bottom: 18px;
            font-size: 18px;
        }

        .categories {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 20px;
        }

        .category-btn {
            padding: 9px 15px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
        }

        .category-btn.active,
        .category-btn:hover {
            background: #183d2b;
            color: white;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .product {
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 12px;
            background: white;
            transition: .2s;
            min-width: 0;
        }

        .product:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px #00000010;
        }

        .product-image,
        .product-placeholder {
            width: 100%;
            height: 150px;
            object-fit: cover;
            object-position: center;
            border-radius: 8px;
            margin-bottom: 10px;
            display: block;
        }

        .product-placeholder {
            background: #f5efdf;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
        }

        .product h4 {
            font-size: 14px;
            margin-bottom: 8px;
            min-height: 32px;
        }

        .product p {
            color: #183d2b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stock-label {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .stock-available {
            background: #e2f3e6;
            color: #183d2b;
        }

        .stock-low {
            background: #fff1d6;
            color: #946200;
        }

        .stock-empty {
            background: #fae8e6;
            color: #b33b32;
        }

        .add-btn {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 7px;
            background: #183d2b;
            color: white;
            cursor: pointer;
            font-size: 13px;
        }

        .add-btn:hover {
            background: #315b42;
        }

        .add-btn:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .product.sold-out {
            opacity: .7;
        }

        .cart-empty {
            text-align: center;
            padding: 30px 5px;
            color: #888;
            font-size: 13px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item h4 {
            font-size: 13px;
            margin-bottom: 6px;
        }

        .cart-item p {
            font-size: 12px;
            color: #777;
        }

        .quantity {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .quantity button {
            width: 27px;
            height: 27px;
            border: none;
            border-radius: 5px;
            background: #e8e1d0;
            cursor: pointer;
        }

        .quantity button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .remove-btn {
            color: #b33b32;
            background: #fae8e6 !important;
        }

        .total {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding: 18px 0;
            border-top: 1px solid #ddd;
            color: #183d2b;
            font-size: 19px;
        }

        .field {
            margin-top: 17px;
        }

        .field label {
            display: block;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            background: white;
            font-size: 13px;
        }

        .field input:focus,
        .field select:focus {
            border-color: #183d2b;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            border: none;
            border-radius: 9px;
            background: #183d2b;
            color: white;
            font-size: 14px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #315b42;
        }

        .submit-btn:disabled {
            background: #999;
            cursor: not-allowed;
        }

        .error {
            background: #fae8e6;
            color: #a93226;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .success {
            background: #e2f3e6;
            color: #183d2b;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .stock-warning {
            background: #fff1d6;
            color: #946200;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 12px;
            display: none;
        }

        @media(max-width: 1100px) {
            .pos-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 750px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 17px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .topbar {
                gap: 10px;
                flex-wrap: wrap;
            }
        }

        @media(max-width: 420px) {
            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <h2>☕ QILMA</h2>
        <h2>COFFEE</h2>
        <p>FRESH COFFEE EVERYDAY</p>
    </div>

    <p class="menu-title">MENU KASIR</p>

    <nav class="menu">
        <a href="{{ route('cashier.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('cashier.transactions.create') }}" class="active">🛒 Transaksi Baru</a>
        <a href="{{ route('cashier.orders') }}">📋 Pesanan Masuk</a>
        <a href="{{ route('cashier.history') }}">🧾 Riwayat Transaksi</a>
        <a href="{{ route('profile.edit') }}">👤 Profil</a>
    </nav>

    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">↪ Logout</button>
        </form>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <h2>Mesin Kasir</h2>
        <div class="user">👤 {{ auth()->user()->name }}</div>
    </div>

    <div class="page-title">
        <h1>Transaksi Baru ☕</h1>
        <p>Pilih menu dan masukkan pesanan pelanggan.</p>
    </div>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="pos-layout">

        <section class="panel">

            <h3>Daftar Menu</h3>

            <div class="categories">
                <button type="button" class="category-btn active" data-category="all">Semua</button>
                <button type="button" class="category-btn" data-category="Coffee">Coffee</button>
                <button type="button" class="category-btn" data-category="Non-Coffee">Non-Coffee</button>
                <button type="button" class="category-btn" data-category="Food">Food</button>
            </div>

            <div class="products">

                @forelse ($products as $product)

                    @php
                        $menuImages = [
                            'Caramel Macchiato' => '01-caramel-macchiato.png',
                            'Flat white' => '02-flat-white.png',
                            'Flat White' => '02-flat-white.png',
                            'Iced Americano' => '03-iced-americano.png',
                            'Iced Cappucino' => '04-iced-cappuccino.png',
                            'Iced Cappuccino' => '04-iced-cappuccino.png',
                            'Iced Coffee Latte' => '05-iced-coffee-latte.png',
                            'Iced Mocha' => '06-iced-mocha.png',
                            'Matcha Latte' => '07-matcha-latte.png',
                            'Vanilla Latte' => '08-vanilla-latte.png',
                            'Boba Milktea' => '09-boba-milktea.png',
                            'Boba Milk Tea' => '09-boba-milktea.png',
                            'Dark Choco' => '10-dark-choco.png',
                            'Lemon Tea' => '11-lemon-tea.png',
                            'Matcha Milk' => '12-matcha-latte.png',
                            'Strawberry Milk' => '13-strawberry-milk.png',
                            'Taro Latte' => '14-taro-latte.png',
                            'Thai Tea' => '15-thai-tea.png',
                            'Vanilla Milk' => '16-vanilla-milk.png',
                            'Beef Burger' => '17-beef-burger.png',
                            'Chicken Katsu Rice' => '18-chicken-katsu-rice.png',
                            'Chicken Nuggets' => '19-chicken-nuggets.png',
                            'Chicken Wings' => '20-chicken-wings.png',
                            'Chocolate Croissant' => '21-chocolate-croissant.png',
                            'Club Sandwich' => '22-club-sandwich.png',
                            'French Fries' => '23-french-fries.png',
                            'Sausage Platter' => '24-sausage-platter.png',
                        ];

                        $image = $menuImages[$product->nama_produk] ?? null;
                        $imagePath = $image
                            ? public_path('images/menu/' . $image)
                            : null;
                    @endphp

                    <div class="product {{ $product->available_quantity <= 0 ? 'sold-out' : '' }}"
                         data-category="{{ $product->kategori }}">

                        @if ($image && file_exists($imagePath))
                            <img
                                src="{{ asset('images/menu/' . $image) }}"
                                alt="{{ $product->nama_produk }}"
                                class="product-image"
                            >
                        @elseif ($product->gambar)
                            <img
                                src="{{ asset('storage/' . $product->gambar) }}"
                                alt="{{ $product->nama_produk }}"
                                class="product-image"
                            >
                        @else
                            <div class="product-placeholder">☕</div>
                        @endif

                        <h4>{{ $product->nama_produk }}</h4>

                        <p>
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </p>

                        @if ($product->available_quantity <= 0)
                            <span class="stock-label stock-empty">Stok Habis</span>
                        @elseif ($product->available_quantity <= 5)
                            <span class="stock-label stock-low">
                                Tersedia {{ $product->available_quantity }} porsi
                            </span>
                        @else
                            <span class="stock-label stock-available">
                                Tersedia {{ $product->available_quantity }} porsi
                            </span>
                        @endif

                        <button type="button"
                            class="add-btn"
                            data-id="{{ $product->id }}"
                            data-name="{{ $product->nama_produk }}"
                            data-price="{{ $product->harga }}"
                            data-stock="{{ $product->available_quantity }}"
                            {{ $product->available_quantity <= 0 ? 'disabled' : '' }}>

                            {{ $product->available_quantity <= 0 ? 'Stok Habis' : '+ Tambah' }}

                        </button>

                    </div>

                @empty

                    <p>Belum ada produk tersedia.</p>

                @endforelse

            </div>
        </section>

        <section class="panel">

            <h3>🛒 Keranjang Pesanan</h3>

            <form action="{{ route('cashier.transactions.store') }}"
                  method="POST"
                  id="transactionForm">

                @csrf

                <div id="cartItems">
                    <div class="cart-empty">
                        Belum ada produk dipilih.
                    </div>
                </div>

                <div id="stockWarning" class="stock-warning"></div>

                <div class="total">
                    <span>Total</span>
                    <span id="totalPrice">Rp 0</span>
                </div>

                <div class="field">
                    <label>Nama Pelanggan</label>
                    <input type="text"
                           name="nama_pelanggan"
                           value="{{ old('nama_pelanggan') }}"
                           placeholder="Masukkan nama pelanggan"
                           required>
                </div>

                <div class="field">
                    <label>Nomor HP (Opsional)</label>
                    <input type="text"
                           name="nomor_hp"
                           value="{{ old('nomor_hp') }}"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div class="field">
                    <label>Metode Pembayaran</label>
                    <select name="metode_pembayaran" required>
                        <option value="">Pilih pembayaran</option>
                        <option value="Cash" {{ old('metode_pembayaran') == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>

                <div id="hiddenItems"></div>

                <button type="submit" class="submit-btn" id="submitBtn" disabled>
                    Simpan Transaksi
                </button>

            </form>

        </section>

    </div>

</main>

<script>
    const cart = {};

    const cartItems = document.getElementById('cartItems');
    const totalPrice = document.getElementById('totalPrice');
    const hiddenItems = document.getElementById('hiddenItems');
    const stockWarning = document.getElementById('stockWarning');
    const submitBtn = document.getElementById('submitBtn');

    function formatRupiah(number) {
        return 'Rp ' + Number(number).toLocaleString('id-ID');
    }

    function renderCart() {

        cartItems.innerHTML = '';
        hiddenItems.innerHTML = '';

        let total = 0;
        let hasItems = false;

        Object.values(cart).forEach(item => {

            hasItems = true;

            const subtotal = item.price * item.quantity;
            total += subtotal;

            const row = document.createElement('div');
            row.className = 'cart-item';

            const info = document.createElement('div');

            const name = document.createElement('h4');
            name.textContent = item.name;

            const price = document.createElement('p');
            price.textContent = formatRupiah(subtotal);

            const stockText = document.createElement('p');
            stockText.textContent =
                'Maksimal tersedia: ' + item.stock + ' porsi';

            info.append(name, price, stockText);

            const controls = document.createElement('div');
            controls.className = 'quantity';

            const minus = document.createElement('button');
            minus.type = 'button';
            minus.textContent = '-';

            minus.addEventListener('click', () => {
                changeQuantity(item.id, -1);
            });

            const qty = document.createElement('span');
            qty.textContent = item.quantity;

            const plus = document.createElement('button');
            plus.type = 'button';
            plus.textContent = '+';
            plus.disabled = item.quantity >= item.stock;

            plus.addEventListener('click', () => {
                changeQuantity(item.id, 1);
            });

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.textContent = '×';
            remove.className = 'remove-btn';

            remove.addEventListener('click', () => {
                delete cart[item.id];
                renderCart();
            });

            controls.append(minus, qty, plus, remove);

            row.append(info, controls);
            cartItems.appendChild(row);

            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = `items[${item.id}][product_id]`;
            inputId.value = item.id;

            const inputQty = document.createElement('input');
            inputQty.type = 'hidden';
            inputQty.name = `items[${item.id}][jumlah]`;
            inputQty.value = item.quantity;

            hiddenItems.append(inputId, inputQty);

        });

        if (!hasItems) {
            cartItems.innerHTML =
                '<div class="cart-empty">Belum ada produk dipilih.</div>';
        }

        totalPrice.textContent = formatRupiah(total);
        stockWarning.style.display = 'none';
        submitBtn.disabled = !hasItems;
    }

    document.querySelectorAll('.add-btn').forEach(button => {

        button.addEventListener('click', function () {

            const id = this.dataset.id;
            const stock = Number(this.dataset.stock);

            if (stock <= 0) return;

            if (!cart[id]) {

                cart[id] = {
                    id: id,
                    name: this.dataset.name,
                    price: Number(this.dataset.price),
                    quantity: 1,
                    stock: stock
                };

            } else {

                if (cart[id].quantity >= stock) {
                    stockWarning.textContent =
                        'Stok ' + cart[id].name +
                        ' hanya tersedia ' + stock + ' porsi.';

                    stockWarning.style.display = 'block';
                    return;
                }

                cart[id].quantity++;
            }

            renderCart();
        });
    });

    function changeQuantity(id, amount) {

        if (!cart[id]) return;

        const newQuantity = cart[id].quantity + amount;

        if (newQuantity > cart[id].stock) {

            stockWarning.textContent =
                'Stok ' + cart[id].name +
                ' hanya tersedia ' + cart[id].stock + ' porsi.';

            stockWarning.style.display = 'block';
            return;
        }

        if (newQuantity <= 0) {
            delete cart[id];
        } else {
            cart[id].quantity = newQuantity;
        }

        renderCart();
    }

    document.querySelectorAll('.category-btn').forEach(button => {

        button.addEventListener('click', function () {

            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            const category = this.dataset.category;

            document.querySelectorAll('.product').forEach(product => {

                product.style.display =
                    category === 'all' ||
                    product.dataset.category === category
                        ? ''
                        : 'none';

            });
        });
    });

    document.getElementById('transactionForm')
        .addEventListener('submit', function(event) {

            if (Object.keys(cart).length === 0) {
                event.preventDefault();
                alert('Pilih minimal satu produk terlebih dahulu!');
                return;
            }

            for (const item of Object.values(cart)) {

                if (item.quantity > item.stock) {
                    event.preventDefault();

                    alert(
                        'Stok ' + item.name +
                        ' tidak mencukupi.'
                    );

                    return;
                }
            }
        });

    renderCart();
</script>

</body>
</html>