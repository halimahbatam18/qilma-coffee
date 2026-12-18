<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QILMA COFFEE | Fresh Coffee Everyday</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f8f7f2;
            color: #183d2b;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* HEADER */
        .header {
            background: #183d2b;
            color: white;
            min-height: 70px;
            padding: 15px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
            color: white;
            white-space: nowrap;
        }

        .brand span {
            color: #e6bd55;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav a {
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .nav a:hover {
            color: #e6bd55;
        }

        .cart-button {
            background: #e6bd55;
            color: #183d2b !important;
            padding: 11px 15px;
            border-radius: 25px;
        }

        .login-button {
            background: white;
            color: #183d2b !important;
            padding: 11px 16px;
            border-radius: 25px;
        }

        .login-button:hover {
            background: #e6bd55;
        }

        /* HERO */
        .hero {
            min-height: 500px;
            display: flex;
            align-items: center;
            padding: 65px 8%;
            background:
                linear-gradient(
                    90deg,
                    rgba(13,19,14,.90),
                    rgba(13,19,14,.63),
                    rgba(13,19,14,.12)
                ),
                url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=2000&q=90');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 480px;
            color: white;
        }

        .hero-label {
            color: #e6bd55;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: 48px;
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .hero h1 span {
            color: #e6bd55;
            font-family: Georgia, serif;
        }

        .hero p {
            color: #eee;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .hero-button {
            display: inline-block;
            background: #e6bd55;
            color: #183d2b;
            padding: 14px 24px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            transition: .3s;
        }

        .hero-button:hover {
            background: white;
            transform: translateY(-3px);
        }

        /* HIGHLIGHTS */
        .highlights {
            background: #183d2b;
            color: white;
            padding: 24px 7%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            text-align: center;
        }

        .highlight h3 {
            color: #e6bd55;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .highlight p {
            font-size: 11px;
            color: #eee;
        }

        /* MENU */
        .menu-section {
            padding: 55px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .section-heading small {
            color: #b18a36;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .section-heading h2 {
            font-family: Georgia, serif;
            font-size: 32px;
            margin-top: 10px;
        }

        .section-heading p {
            color: #777;
            font-size: 13px;
            margin-top: 10px;
        }

        /* SEARCH */
        .menu-tools {
            max-width: 700px;
            margin: 0 auto 35px;
        }

        .search-box input {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 30px;
            outline: none;
            font-size: 13px;
        }

        .search-box input:focus {
            border-color: #183d2b;
        }

        .filters {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 17px;
        }

        .filter-btn {
            border: 1px solid #183d2b;
            color: #183d2b;
            background: transparent;
            padding: 10px 18px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: #183d2b;
            color: white;
        }

        /* CATEGORY */
        .category-section {
            margin-bottom: 45px;
        }

        .category-title {
            font-family: Georgia, serif;
            font-size: 24px;
            margin-bottom: 22px;
            padding-bottom: 13px;
            border-bottom: 2px solid #183d2b;
        }

        /* PRODUCT */
        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            transition: .3s;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
        }

        .product-image {
            width: 100%;
            height: 185px;
            display: block;
            object-fit: cover;
            background: #eee9dc;
        }

        .product-placeholder {
            height: 185px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eee9dc;
            font-size: 45px;
        }

        .product-info {
            padding: 17px;
        }

        .product-category {
            font-size: 10px;
            color: #999;
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product h3 {
            font-size: 15px;
            margin-bottom: 9px;
            line-height: 1.4;
        }

        .product-description {
            color: #888;
            font-size: 11px;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .product-price {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #183d2b;
        }

        .order-button {
            width: 100%;
            display: block;
            padding: 12px 8px;
            background: #183d2b;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .order-button:hover {
            background: #376b4c;
        }

        .empty-message,
        .no-search-result {
            text-align: center;
            padding: 35px;
            color: #888;
            font-size: 13px;
        }

        .no-search-result {
            display: none;
        }

        .success-message {
            background: #d9eddf;
            color: #183d2b;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 13px;
            text-align: center;
        }

        .error-message {
            background: #f8d7da;
            color: #842029;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 13px;
        }

        /* ABOUT */
        .about {
            background: #eeeade;
            padding: 55px 8%;
            text-align: center;
        }

        .about h2 {
            font-family: Georgia, serif;
            font-size: 30px;
            margin-bottom: 15px;
        }

        .about p {
            max-width: 650px;
            margin: auto;
            color: #666;
            font-size: 13px;
            line-height: 1.9;
        }

        /* FOOTER */
        footer {
            background: #183d2b;
            color: white;
            padding: 35px 7% 20px;
            text-align: center;
        }

        footer h2 {
            font-size: 20px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        footer h2 span {
            color: #e6bd55;
        }

        footer p {
            font-size: 11px;
            color: #ddd;
            line-height: 1.8;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.2);
            margin-top: 25px;
            padding-top: 18px;
        }

        /* TABLET */
        @media(max-width: 900px) {
            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                min-height: 440px;
            }
        }

        /* MOBILE */
        @media(max-width: 600px) {
            .header {
                padding: 13px 4%;
                min-height: 62px;
                gap: 7px;
            }

            .brand {
                font-size: 14px;
                letter-spacing: 1px;
            }

            .nav {
                gap: 7px;
            }

            .nav a {
                font-size: 9px;
            }

            .cart-button,
            .login-button {
                padding: 9px 10px;
            }

            .hero {
                min-height: 410px;
                padding: 35px 7%;
                background-position: center;
            }

            .hero-content {
                max-width: 310px;
            }

            .hero-label {
                font-size: 9px;
                letter-spacing: 2px;
            }

            .hero h1 {
                font-size: 31px;
            }

            .hero p {
                font-size: 11px;
                line-height: 1.8;
            }

            .hero-button {
                padding: 12px 18px;
                font-size: 11px;
            }

            .highlights {
                padding: 20px 4%;
                gap: 7px;
            }

            .highlight h3 {
                font-size: 15px;
            }

            .highlight p {
                font-size: 9px;
            }

            .menu-section {
                padding: 35px 5%;
            }

            .section-heading h2 {
                font-size: 27px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .filters {
                gap: 7px;
            }

            .filter-btn {
                padding: 9px 13px;
                font-size: 10px;
            }

            .category-title {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-image,
            .product-placeholder {
                height: 125px;
            }

            .product-info {
                padding: 12px 10px;
            }

            .product h3 {
                font-size: 13px;
            }

            .product-description {
                font-size: 10px;
            }

            .product-price {
                font-size: 12px;
            }

            .order-button {
                padding: 11px 5px;
                font-size: 10px;
            }

            .about {
                padding: 38px 7%;
            }

            .about h2 {
                font-size: 25px;
            }

            .about p {
                font-size: 11px;
            }

            footer {
                padding: 28px 5% 18px;
            }
        }

        @media(max-width: 360px) {
            .brand {
                font-size: 12px;
            }

            .nav {
                gap: 5px;
            }

            .nav a {
                font-size: 8px;
            }

            .cart-button,
            .login-button {
                padding: 8px;
            }

            .hero h1 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

@php
    $cart = session('cart', []);
    $cartCount = collect($cart)->sum('quantity');

    $groupedProducts = $products->groupBy('kategori');

    $categoryOrder = ['Coffee', 'Non-Coffee', 'Food'];

    $categoryIcons = [
        'Coffee' => '☕',
        'Non-Coffee' => '🥤',
        'Food' => '🍔',
    ];

    // Daftar foto produk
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
@endphp

<!-- HEADER -->
<header class="header">

    <a href="{{ route('shop') }}" class="brand">
        QILMA <span>COFFEE</span>
    </a>

    <nav class="nav">

        <a href="#menu">Menu</a>

        <a href="{{ route('cart.index') }}" class="cart-button">
            🛒 Cart ({{ $cartCount }})
        </a>

        @guest
            <a href="{{ route('login') }}" class="login-button">
                Login
            </a>
        @else
            <a href="{{ route('customer.dashboard') }}" class="login-button">
                My Account
            </a>
        @endguest

    </nav>

</header>

<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <div class="hero-label">
            WELCOME TO QILMA COFFEE
        </div>

        <h1>
            Discover The Art Of Perfect
            <span>Coffee.</span>
        </h1>

        <p>
            Experience the finest coffee crafted with passion and taste.
            Enjoy your favorite drinks and delicious food
            with every sip and every bite.
        </p>

        <a href="#menu" class="hero-button">
            Discover Our Menu →
        </a>

    </div>

</section>

<!-- HIGHLIGHTS -->
<section class="highlights">

    <div class="highlight">
        <h3>Fresh</h3>
        <p>Freshly Prepared</p>
    </div>

    <div class="highlight">
        <h3>Quality</h3>
        <p>Selected Ingredients</p>
    </div>

    <div class="highlight">
        <h3>Delicious</h3>
        <p>Made With Passion</p>
    </div>

</section>

<!-- MENU -->
<section class="menu-section" id="menu">

    <div class="section-heading">
        <small>GOOD TASTE, GOOD MOOD</small>
        <h2>Explore Our Menu</h2>
        <p>Find your favorite drink and food at QILMA COFFEE.</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- SEARCH -->
    <div class="menu-tools">

        <div class="search-box">
            <input
                type="text"
                id="productSearch"
                placeholder="🔍 Search your favorite menu..."
            >
        </div>

        <div class="filters">

            <button class="filter-btn active" data-filter="all">
                All Menu
            </button>

            <button class="filter-btn" data-filter="Coffee">
                ☕ Coffee
            </button>

            <button class="filter-btn" data-filter="Non-Coffee">
                🥤 Non-Coffee
            </button>

            <button class="filter-btn" data-filter="Food">
                🍔 Food
            </button>

        </div>

    </div>

    @if($products->isEmpty())

        <p class="empty-message">
            Belum ada produk tersedia.
        </p>

    @else

        @foreach($categoryOrder as $categoryName)

            @if(isset($groupedProducts[$categoryName]))

                <div class="category-section"
                     data-category-section="{{ $categoryName }}">

                    <h2 class="category-title">
                        {{ $categoryIcons[$categoryName] }}
                        {{ $categoryName }}
                    </h2>

                    <div class="products">

                        @foreach($groupedProducts[$categoryName]->sortBy('nama_produk') as $product)

                            @php
                                $imageFile = $menuImages[$product->nama_produk] ?? null;
                                $imagePath = $imageFile
                                    ? public_path('images/menu/' . $imageFile)
                                    : null;
                            @endphp

                            <div class="product"
                                 data-category="{{ $categoryName }}"
                                 data-name="{{ strtolower($product->nama_produk) }}">

                                <!-- FOTO PRODUK -->
                                @if($imageFile && file_exists($imagePath))
                                    <img
                                        src="{{ asset('images/menu/' . $imageFile) }}"
                                        alt="{{ $product->nama_produk }}"
                                        class="product-image"
                                        loading="lazy"
                                    >
                                @elseif($product->gambar)
                                    <img
                                        src="{{ asset('storage/' . $product->gambar) }}"
                                        alt="{{ $product->nama_produk }}"
                                        class="product-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="product-placeholder">
                                        {{ $categoryIcons[$categoryName] ?? '☕' }}
                                    </div>
                                @endif

                                <div class="product-info">

                                    <p class="product-category">
                                        {{ $product->kategori }}
                                    </p>

                                    <h3>{{ $product->nama_produk }}</h3>

                                    @if($product->deskripsi)
                                        <p class="product-description">
                                            {{ $product->deskripsi }}
                                        </p>
                                    @endif

                                    <p class="product-price">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </p>

                                    <form action="{{ route('cart.add', $product->id) }}"
                                          method="POST">
                                        @csrf

                                        <button type="submit" class="order-button">
                                            Order Now
                                        </button>
                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>

            @endif

        @endforeach

        <!-- KATEGORI TAMBAHAN -->
        @foreach($groupedProducts as $categoryName => $categoryProducts)

            @if(!in_array($categoryName, $categoryOrder))

                <div class="category-section"
                     data-category-section="{{ $categoryName }}">

                    <h2 class="category-title">
                        {{ $categoryName }}
                    </h2>

                    <div class="products">

                        @foreach($categoryProducts->sortBy('nama_produk') as $product)

                            @php
                                $imageFile = $menuImages[$product->nama_produk] ?? null;
                                $imagePath = $imageFile
                                    ? public_path('images/menu/' . $imageFile)
                                    : null;
                            @endphp

                            <div class="product"
                                 data-category="{{ $categoryName }}"
                                 data-name="{{ strtolower($product->nama_produk) }}">

                                <!-- FOTO PRODUK -->
                                @if($imageFile && file_exists($imagePath))
                                    <img
                                        src="{{ asset('images/menu/' . $imageFile) }}"
                                        alt="{{ $product->nama_produk }}"
                                        class="product-image"
                                        loading="lazy"
                                    >
                                @elseif($product->gambar)
                                    <img
                                        src="{{ asset('storage/' . $product->gambar) }}"
                                        alt="{{ $product->nama_produk }}"
                                        class="product-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="product-placeholder">
                                        ☕
                                    </div>
                                @endif

                                <div class="product-info">

                                    <p class="product-category">
                                        {{ $product->kategori }}
                                    </p>

                                    <h3>{{ $product->nama_produk }}</h3>

                                    @if($product->deskripsi)
                                        <p class="product-description">
                                            {{ $product->deskripsi }}
                                        </p>
                                    @endif

                                    <p class="product-price">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </p>

                                    <form action="{{ route('cart.add', $product->id) }}"
                                          method="POST">
                                        @csrf

                                        <button type="submit" class="order-button">
                                            Order Now
                                        </button>
                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>

            @endif

        @endforeach

    @endif

    <div class="no-search-result" id="noSearchResult">
        Menu yang kamu cari tidak ditemukan.
    </div>

</section>

<!-- ABOUT -->
<section class="about">

    <h2>About QILMA COFFEE</h2>

    <p>
        QILMA COFFEE is a place where great coffee meets
        delightful moments. We believe every cup has its own story.
        Enjoy quality drinks, delicious food, and a warm experience
        with us. Fresh Coffee Everyday.
    </p>

</section>

<!-- FOOTER -->
<footer>

    <h2>QILMA <span>COFFEE</span></h2>

    <p>Fresh Coffee Everyday.</p>
    <p>Thank you for choosing QILMA COFFEE.</p>

    <div class="footer-bottom">
        <p>© 2026 QILMA COFFEE. All Rights Reserved.</p>
    </div>

</footer>

<!-- JAVASCRIPT SEARCH & FILTER -->
<script>
    const searchInput = document.getElementById('productSearch');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const products = document.querySelectorAll('.product');
    const sections = document.querySelectorAll('.category-section');
    const noResult = document.getElementById('noSearchResult');

    let activeCategory = 'all';

    function filterProducts() {

        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        products.forEach(product => {

            const name = product.dataset.name;
            const category = product.dataset.category;

            const matchesName = name.includes(keyword);

            const matchesCategory =
                activeCategory === 'all' ||
                category === activeCategory;

            const visible = matchesName && matchesCategory;

            product.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }

        });

        sections.forEach(section => {

            const visibleProducts = [
                ...section.querySelectorAll('.product')
            ].filter(product => product.style.display !== 'none');

            section.style.display =
                visibleProducts.length > 0 ? '' : 'none';

        });

        noResult.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterProducts);

    filterButtons.forEach(button => {

        button.addEventListener('click', function() {

            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });

            this.classList.add('active');

            activeCategory = this.dataset.filter;

            filterProducts();

        });

    });
</script>

</body>
</html>