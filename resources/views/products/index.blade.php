<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Văn Phòng Phẩm Cao Cấp</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #F2F8F3;
            --white:        #FFFFFF;
            --dark:         #162418;
            --accent:       #2A7A3B;
            --accent-light: #E4F4E7;
            --accent-mid:   #C2E3C8;
            --muted:        #5C7A62;
            --border:       #D0E8D5;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── Header ── */
        header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            gap: 24px;
        }
        .logo h1 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 4px;
        }
        .nav-menu a {
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            padding: 8px 14px;
            border-radius: 8px;
            transition: all .2s;
        }
        .nav-menu a:hover {
            background: var(--accent-light);
            color: var(--accent);
        }
        .nav-icons {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-icons .icon {
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            padding: 8px 14px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            background: var(--white);
            transition: all .2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .nav-icons .icon:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-light);
        }
        .nav-icons .cart {
            position: relative;
        }
        .badge {
            background: var(--accent);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }
        .nav-icons form button {
            font-size: 13px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            color: var(--muted);
            padding: 8px 14px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            background: var(--white);
            cursor: pointer;
            transition: all .2s;
        }
        .nav-icons form button:hover {
            border-color: #c0392b;
            color: #c0392b;
            background: #fff5f5;
        }

        /* ── Hero ── */
        .hero {
            background: linear-gradient(135deg, #1a5c28 0%, #2A7A3B 50%, #3a9e50 100%);
            padding: 80px 0 90px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-content {
            position: relative;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }
        .hero-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            font-weight: 800;
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 16px;
        }
        .hero-content p {
            font-size: 18px;
            color: rgba(255,255,255,.8);
            margin-bottom: 32px;
        }
        .btn-primary {
            display: inline-block;
            padding: 14px 36px;
            background: var(--white);
            color: var(--accent);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(0,0,0,.15);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
        }

        /* ── Section Title ── */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--dark);
            text-align: center;
            margin-bottom: 36px;
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 48px;
            height: 3px;
            background: var(--accent);
            border-radius: 2px;
            margin: 12px auto 0;
        }

        /* ── Categories ── */
        .categories {
            padding: 64px 0;
            background: var(--white);
            border-bottom: 1px solid var(--border);
        }
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }
        .category-card {
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 24px 16px;
            text-align: center;
            cursor: pointer;
            transition: all .25s;
        }
        .category-card:hover {
            border-color: var(--accent);
            background: var(--accent-light);
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(42,122,59,.12);
        }
        .category-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .category-card h3 {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
        }

        /* ── Products ── */
        .products {
            padding: 64px 0;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all .25s;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(42,122,59,.13);
        }
        .product-image {
            position: relative;
            background: var(--bg);
            overflow: hidden;
        }
        .product-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            transition: transform .35s ease;
        }
        .product-card:hover .product-image img {
            transform: scale(1.04);
        }
        .product-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            left: auto;
            z-index: 2;
        }
        .product-badge.sale {
            background: var(--accent);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            padding: 3px 5px;
            border-radius: 6px;
            letter-spacing: .03em;
        }
        .product-info {
            padding: 16px 18px 18px;
        }
        .product-info h3 {
            font-size: 14.5px;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .product-info h3 a {
            text-decoration: none;
            color: var(--dark);
            transition: color .2s;
        }
        .product-info h3 a:hover { color: var(--accent); }
        .price {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-bottom: 4px;
        }
        .current-price {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
        }
        .current-price::after { content: 'đ'; font-size: 13px; }
        .old-price {
            font-size: 12px;
            color: #bbb;
            text-decoration: line-through;
        }
        .old-price::after { content: 'đ'; font-size: 10px; }
        .discount-label {
            font-size: 12px;
            color: #c0392b;
            margin-bottom: 14px;
        }
        .btn-add-cart {
            width: 100%;
            padding: 10px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            letter-spacing: .02em;
        }
        .btn-add-cart:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(42,122,59,.3);
        }

        /* ── About ── */
        .about {
            padding: 64px 0;
            background: var(--white);
            border-top: 1px solid var(--border);
        }
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }
        .about-text h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 14px;
        }
        .about-text p {
            font-size: 14.5px;
            line-height: 1.8;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .features {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 16px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 18px;
            transition: all .2s;
        }
        .feature-item:hover {
            border-color: var(--accent-mid);
            background: var(--accent-light);
        }
        .feature-icon { font-size: 24px; flex-shrink: 0; }
        .feature-item h4 {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 2px;
        }
        .feature-item p { font-size: 12.5px; color: var(--muted); }

        /* ── Footer ── */
        footer {
            background: var(--dark);
            color: rgba(255,255,255,.75);
            padding: 48px 0 0;
        }
        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 12px;
        }
        .footer-section h4 {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--accent-mid);
            margin-bottom: 14px;
        }
        .footer-section p { font-size: 13.5px; line-height: 1.8; }
        .footer-section ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .footer-section ul a {
            text-decoration: none;
            font-size: 13.5px;
            color: rgba(255,255,255,.65);
            transition: color .2s;
        }
        .footer-section ul a:hover { color: var(--accent-mid); }
        .footer-bottom {
            text-align: center;
            padding: 18px 0;
            font-size: 12.5px;
            color: rgba(255,255,255,.35);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .hero-content h2 { font-size: 32px; }
            .nav-menu { display: none; }
            .about-content { grid-template-columns: 1fr; }
            .footer-content { grid-template-columns: 1fr; gap: 28px; }
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <h1>📚 HuuHieu Shop</h1>
                </div>
                <ul class="nav-menu">
                    <li><a href="#home">Trang chủ</a></li>
                    <li><a href="#products">Sản phẩm</a></li>
                    <li><a href="#about">Về chúng tôi</a></li>
                    <li><a href="#contact">Liên hệ</a></li>
                </ul>
                @guest
                    <div class="nav-icons">
                        <a href="#" class="icon">🔍</a>
                        <a href="{{ route('login') }}" class="icon user-icon">👤 Đăng nhập</a>
                        <a href="{{ route('login') }}" class="icon cart">🛒 <span class="badge">0</span></a>
                    </div>
                @endguest
                @auth
                    <div class="nav-icons">
                        <a href="{{route('user.profile')}}" class="icon">👤</a>
                        <form method="POST" action="{{ route('user.logout') }}" novalidate>
                            @csrf
                            <button>Đăng xuất</button>
                        </form>
                        <a href="{{ route('cart') }}" class="icon cart">🛒 <span class="badge">0</span></a>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h2>Văn Phòng Phẩm Chất Lượng Cao</h2>
                <p>Đáp ứng mọi nhu cầu học tập và làm việc của bạn</p>
                <a href="#products" class="btn btn-primary">Mua sắm ngay</a>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories">
        <div class="container">
            <h2 class="section-title">Danh mục sản phẩm</h2>
            <div class="category-grid">
                @foreach($categories as $c)
                    <div class="category-card">
                        <h3 style="font-size: 20px">{{ $c->name }}</h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Products -->
    <section class="products" id="products">
        <div class="container">
            <h2 class="section-title">Sản phẩm nổi bật</h2>
            <div class="product-grid">
                @foreach($products as $p)
                    @foreach($p->productImages as $img)
                        <div class="product-card">
                            <div class="product-image">
                                @if($p->price->discount != 0)
                                    <div class="product-badge sale">-{{ $p->price->discount }}%</div>
                                @endif
                                <img src="{{ asset('storage/images/products/' . $img->image_url) }}" alt="{{ $p->name }}">
                            </div>
                    @endforeach
                            <div class="product-info">
                                <h3><a href="{{ route('product.detail', $p->id) }}">{{ $p->name }}</a></h3>
                                <div class="price">
                                    <span class="current-price">{{ number_format($p->price->final) }}</span>
                                    <span class="old-price">{{ number_format($p->price->original) }}</span>
                                </div>
                                <div class="discount-label">Tiết kiệm: {{ number_format($p->price->original - $p->price->final) }}đ</div>
                                <a href="{{ route('cart_item', $p->id) }}">
                                    <button class="btn-add-cart">🛒 Thêm vào giỏ</button>
                                </a>
                            </div>
                        </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">Về chúng tôi</h2>
            <div class="about-content">
                <div class="about-text">
                    <h3>Cửa hàng văn phòng phẩm uy tín</h3>
                    <p>Với hơn 10 năm kinh nghiệm trong lĩnh vực cung cấp văn phòng phẩm, chúng tôi cam kết mang đến cho khách hàng những sản phẩm chất lượng cao với giá cả hợp lý.</p>
                    <p>Đội ngũ nhân viên nhiệt tình, chu đáo luôn sẵn sàng tư vấn và hỗ trợ bạn chọn lựa sản phẩm phù hợp nhất.</p>
                </div>
                <div class="features">
                    <div class="feature-item">
                        <div class="feature-icon">✅</div>
                        <div>
                            <h4>Chất lượng đảm bảo</h4>
                            <p>Hàng chính hãng 100%</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">🚚</div>
                        <div>
                            <h4>Giao hàng nhanh</h4>
                            <p>Miễn phí với đơn từ 200k</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💰</div>
                        <div>
                            <h4>Giá tốt nhất</h4>
                            <p>Cam kết giá cạnh tranh</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>📚 HuuHieu Shop</h3>
                    <p>Địa chỉ uy tín cho mọi nhu cầu văn phòng phẩm của bạn</p>
                </div>
                <div class="footer-section">
                    <h4>Liên kết</h4>
                    <ul>
                        <li><a href="#home">Trang chủ</a></li>
                        <li><a href="#products">Sản phẩm</a></li>
                        <li><a href="#about">Về chúng tôi</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Liên hệ</h4>
                    <p>📞 Hotline: 1900-xxxx</p>
                    <p>✉️ Email: hieukl1235@gmail.com</p>
                    <p>📍 Ninh Kiều, Cần Thơ</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 HuuHieu Shop. Tất cả quyền được bảo lưu.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>