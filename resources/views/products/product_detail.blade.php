<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Sản Phẩm</title>
    <link rel="stylesheet" href="{{ asset('css/product_detail.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #F4FAF5;
            --dark: #1A2B1C;
            --accent: #2E7D45;
            --accent-light: #E8F5EB;
            --muted: #5E7A63;
            --border: #C8E0CC;
            --white: #FFFFFF;
            --gold: #D4A853;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
            min-height: 100vh;
        }

        .page-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px 80px;
        }

        /* ── Breadcrumb ── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 24px 0 32px;
            font-size: 13px;
            color: var(--muted);
            letter-spacing: 0.02em;
        }
        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }
        .breadcrumb a:hover { color: var(--accent); }
        .breadcrumb span:last-child { color: var(--dark); font-weight: 500; }
        .breadcrumb .sep { opacity: .4; }

        /* ── Product Detail Layout ── */
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: start;
        }

        /* ── Gallery ── */
        .product-gallery { position: sticky; top: 24px; }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .image-grid img {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 12px;
            object-fit: cover;
            transition: transform .35s ease, box-shadow .35s ease;
            cursor: zoom-in;
        }
        .image-grid img:first-child {
            grid-column: span 2;
            aspect-ratio: 4/3;
        }
        .image-grid img:hover {
            transform: scale(1.02);
            box-shadow: 0 16px 40px rgba(0,0,0,.12);
        }

        /* ── Product Info ── */
        .product-info {
            display: flex;
            flex-direction: column;
            gap: 24px;
            padding-top: 8px;
        }

        .product-brand {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--accent);
            background: var(--accent-light);
            padding: 6px 14px;
            border-radius: 20px;
            width: fit-content;
        }

        .product-name {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.25;
            color: var(--dark);
            letter-spacing: -.01em;
        }

        /* ── Rating ── */
        .product-rating {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .stars {
            color: var(--gold);
            font-size: 18px;
            letter-spacing: 2px;
        }
        .rating-count {
            font-size: 13px;
            color: var(--muted);
        }

        /* ── Divider ── */
        .divider {
            height: 1px;
            background: var(--border);
        }

        /* ── Price ── */
        .price-section {
            display: flex;
            align-items: baseline;
            gap: 14px;
            flex-wrap: wrap;
        }
        .current-price {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            color: var(--accent);
        }
        .current-price::after { content: '₫'; font-size: 20px; margin-left: 2px; }
        .original-price {
            font-size: 17px;
            color: var(--muted);
            text-decoration: line-through;
        }
        .original-price::after { content: '₫'; font-size: 13px; margin-left: 1px; }
        .discount-badge {
            background: var(--accent);
            color: var(--white);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: .03em;
        }

        /* ── Variants ── */
        .variant-section { display: flex; flex-direction: column; gap: 12px; }
        .variant-label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
        }
        .variant-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .variant-option {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 8px 18px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            background: var(--white);
            transition: all .2s;
            color: var(--dark);
        }
        .variant-option:hover,
        .variant-option.active {
            border-color: var(--accent);
            background: var(--accent-light);
            color: var(--accent);
        }
        .variant-option span:last-child { /* remove trailing " - " */ }

        /* ── Quantity ── */
        .quantity-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .quantity-label {
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .05em;
            color: var(--muted);
            text-transform: uppercase;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: var(--white);
        }
        .quantity-selector button {
            width: 42px;
            height: 42px;
            border: none;
            background: transparent;
            font-size: 18px;
            font-weight: 400;
            color: var(--dark);
            cursor: pointer;
            transition: background .2s;
        }
        .quantity-selector button:hover { background: var(--accent-light); color: var(--accent); }
        .quantity-selector input {
            width: 56px;
            height: 42px;
            border: none;
            border-left: 1.5px solid var(--border);
            border-right: 1.5px solid var(--border);
            text-align: center;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
            background: var(--white);
            outline: none;
            -moz-appearance: textfield;
        }
        .quantity-selector input::-webkit-outer-spin-button,
        .quantity-selector input::-webkit-inner-spin-button { -webkit-appearance: none; }

        /* ── Action Buttons ── */
        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn {
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .25s ease;
            letter-spacing: .02em;
        }
        .btn-primary {
            flex: 1;
            min-width: 160px;
            padding: 14px 24px;
            background: var(--dark);
            color: var(--white);
        }
        .btn-primary:hover {
            background: #333;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(0,0,0,.18);
        }
        .btn-secondary {
            flex: 1;
            min-width: 120px;
            padding: 14px 24px;
            background: var(--accent);
            color: var(--white);
        }
        .btn-secondary:hover {
            background: #236335;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(46,125,69,.3);
        }
        .btn-icon {
            width: 50px;
            height: 50px;
            padding: 0;
            background: var(--white);
            border: 1.5px solid var(--border);
            font-size: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
        }
        .btn-icon:hover {
            background: var(--accent-light);
            border-color: var(--accent);
            transform: scale(1.05);
        }

        /* ── Meta Info ── */
        .meta-info {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .meta-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--muted);
        }
        .meta-row strong { color: var(--dark); font-weight: 600; min-width: 90px; }
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-active { background: #EAFAF1; color: #1D8A4E; }
        .status-inactive { background: #FEF0EE; color: var(--accent); }

        /* ── Description ── */
        .product-description {
            margin-top: 60px;
            background: var(--white);
            border-radius: 16px;
            padding: 40px;
            border: 1px solid var(--border);
        }
        .product-description h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--dark);
        }
        .product-description p {
            font-size: 15px;
            line-height: 1.8;
            color: var(--muted);
        }

        /* ── Reviews ── */
        .reviews-section {
            margin-top: 48px;
        }
        .reviews-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--border);
        }
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 20px;
        }
        .review-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            transition: box-shadow .25s, transform .25s;
        }
        .review-card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
            transform: translateY(-2px);
        }
        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .reviewer-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .reviewer-name::before {
            content: '';
            display: inline-block;
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--accent-light);
            flex-shrink: 0;
        }
        .review-rating { color: var(--gold); font-size: 14px; letter-spacing: 1px; }
        .review-content {
            font-size: 14px;
            line-height: 1.7;
            color: var(--muted);
        }
        .btn-delete-review {
            margin-top: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 14px;
            border: 1.5px solid #f0c4c4;
            border-radius: 8px;
            background: #fff5f5;
            color: #c0392b;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }
        .btn-delete-review:hover {
            background: #c0392b;
            border-color: #c0392b;
            color: #fff;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .product-detail { grid-template-columns: 1fr; gap: 36px; }
            .product-gallery { position: static; }
            .product-name { font-size: 26px; }
            .current-price { font-size: 28px; }
            .product-description { padding: 28px 20px; }
            .reviews-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="page-wrapper">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="#">Trang chủ</a>
        <span class="sep">/</span>
        <a href="#">Bút viết</a>
        <span class="sep">/</span>
        <span>{{ $p->name }}</span>
    </div>

    <!-- Product Detail -->
    <div class="product-detail">

        <!-- Gallery -->
        <div class="product-gallery">
            <div class="image-grid">
                @foreach($p->productVariants as $pv)
                    @foreach($pv->variantImages as $vi)
                        <img src="{{ asset('storage/images/variants/'. $vi->image_url) }}" alt="Ảnh sản phẩm">
                    @endforeach
                @endforeach
            </div>
        </div>

        <!-- Product Info -->
        <div class="product-info">
            <div class="product-brand">Thương hiệu: {{ $p->brand->name }}</div>
            <h1 class="product-name">{{ $p->name }}</h1>

            <div class="product-rating">
                <div class="stars">★★★★★</div>
                <span class="rating-count">(128 đánh giá)</span>
            </div>

            <div class="divider"></div>

            <!-- Price -->
            <div class="price-section">
                <span class="current-price">{{ number_format($p->price->final) }}</span>
                <span class="original-price">{{ number_format($p->price->original) }}</span>
                <span class="discount-badge">-{{ $p->price->discount }}%</span>
            </div>

            <div class="divider"></div>

            <!-- Variant -->
            <div class="variant-section">
                <div class="variant-label">Phân loại</div>
                <div class="variant-options">
                    @foreach($p->productVariants as $ps)
                        <span class="variant-option active">
                            @foreach ($ps->variantAttributes as $va)
                                <span>{{ $va->attributeValue->value }} - </span>
                            @endforeach
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- Quantity -->
            <div class="quantity-section">
                <span class="quantity-label">Số lượng</span>
                <div class="quantity-selector">
                    <button onclick="decreaseQuantity()">−</button>
                    <input type="number" id="quantity" value="1" min="1" max="150">
                    <button onclick="increaseQuantity()">+</button>
                </div>
            </div>

            <!-- Buttons -->
            <div class="action-buttons">
                <button class="btn btn-primary">🛒 Thêm vào giỏ</button>
                <button class="btn btn-secondary">Mua ngay</button>
                <button class="btn btn-icon">♥</button>
            </div>

            <!-- Meta Info -->
            <div class="meta-info">
                <div class="meta-row">
                    <strong>Danh mục:</strong>
                    <span>{{ $p->category->name }}</span>
                </div>
                <div class="meta-row">
                    <strong>Trạng thái:</strong>
                    @if($p->status == 'active')
                        <span class="status-badge status-active">✓ Còn hàng</span>
                    @else
                        <span class="status-badge status-inactive">Hết hàng</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Description -->
    <div class="product-description">
        <h2>Mô tả sản phẩm</h2>
        <p>{{ $p->description }}</p>
    </div>

    <!-- Reviews -->
    <div class="reviews-section">
        <div class="reviews-title">Đánh giá của khách hàng</div>
        <div class="reviews-grid">
            @foreach($reviews as $r)
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-name">{{ $r->user->name }}</div>
                        @if($r->rating == 5)
                            <div class="review-rating">★★★★★</div>
                        @elseif($r->rating == 4)
                            <div class="review-rating">★★★★☆</div>
                        @elseif($r->rating == 3)
                            <div class="review-rating">★★★☆☆</div>
                        @elseif($r->rating == 2)
                            <div class="review-rating">★★☆☆☆</div>
                        @elseif($r->rating == 1)
                            <div class="review-rating">★☆☆☆☆</div>
                        @else
                            <div class="review-rating">☆☆☆☆☆</div>
                        @endif
                    </div>
                    <div class="review-content">{{ $r->comment }}</div>
                    @if(auth()->check() && auth()->user()->id == $r->user_id)

                    <a href="{{ route('reviews.destroy', $r->id) }}"
                       onclick="return confirm('Bạn có chắc muốn xóa đánh giá này?')"
                       class="btn-delete-review">
                        🗑 Xóa
                    </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

</div>

<script>
function increaseQuantity() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) < parseInt(input.max)) {
        input.value = parseInt(input.value) + 1;
    }
}
function decreaseQuantity() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>

</body>
</html>