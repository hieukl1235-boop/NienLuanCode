<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Văn Phòng Phẩm Cao Cấp</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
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
                        <a href="#" class="icon">🔍</a>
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

    <!-- Hero Section -->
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
                        <div class="category-icon">📝</div>
                        <h3>{{ $c->name }}</h3>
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
                                <div class="placeholder-img">
                                    <img style="height: 200px"
                                        src="{{ asset('storage/images/products/' . $img->image_url)}}"></img>
                                </div>
                    @endforeach

                        </div>
                        <div class="product-info">
                            <h3><a style="text-decoration: none"
                                    href="{{ route('product.detail', $p->id) }}">{{$p->name}}</a></h3>
                            <div class="price">
                                <span class="old-price">{{ number_format($p->price->original) }}</span>
                                <span class="current-price">{{ number_format($p->price->final)}}</span>
                            </div>
                            <div class="discount-label">Tiết kiệm:
                                {{ number_format($p->price->original - $p->price->final) }}
                            </div>
                            <a href="{{ route('cart_item', $p->id) }}">
                                <button class="btn btn-add-cart">Thêm vào giỏ</button>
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
                    <p>Với hơn 10 năm kinh nghiệm trong lĩnh vực cung cấp văn phòng phẩm, chúng tôi cam kết mang đến cho
                        khách hàng những sản phẩm chất lượng cao với giá cả hợp lý.</p>
                    <p>Đội ngũ nhân viên nhiệt tình, chu đáo luôn sẵn sàng tư vấn và hỗ trợ bạn chọn lựa sản phẩm phù
                        hợp nhất.</p>
                </div>
                <div class="features">
                    <div class="feature-item">
                        <div class="feature-icon">✅</div>
                        <h4>Chất lượng đảm bảo</h4>
                        <p>Hàng chính hãng 100%</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">🚚</div>
                        <h4>Giao hàng nhanh</h4>
                        <p>Miễn phí với đơn từ 200k</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💰</div>
                        <h4>Giá tốt nhất</h4>
                        <p>Cam kết giá cạnh tranh</p>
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
                    <h3>VPP Store</h3>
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