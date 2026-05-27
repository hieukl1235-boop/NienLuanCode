<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng - Văn Phòng Phẩm</title>
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #EBF8FF;
            --white: #FFFFFF;
            --dark: #0A2540;
            --accent: #0081C8;
            --accent-light: #D6F1FC;
            --accent-mid: #B8DFF2;
            --muted: #4A7A9B;
            --border: #B8DFF2;
            --red: #E8293A;
        }

        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--dark);
            min-height: 100vh;
        }

        /* ── Header ── */
        .header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-icons {
            display: flex;
            gap: 6px;
        }

        .header-icons span {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-size: 16px;
            cursor: pointer;
            transition: all .2s;
        }

        .header-icons span:hover {
            background: var(--accent-light);
            border-color: var(--accent);
        }

        /* ── Container ── */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 24px 64px;
        }

        /* ── Breadcrumb ── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .breadcrumb a:hover {
            color: var(--accent);
        }

        .breadcrumb span:last-child {
            color: var(--dark);
            font-weight: 500;
        }

        /* ── Page Title ── */
        .title-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
        }

        .btn-back {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--accent);
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all .2s;
        }

        .btn-back:hover {
            background: var(--accent);
            color: var(--white);
            border-color: var(--accent);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title::before {
            content: '🛒';
            font-size: 26px;
        }

        /* ── Layout ── */
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 28px;
            align-items: start;
        }

        /* ── Cart Items ── */
        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .cart-item {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 18px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
            transition: box-shadow .25s, transform .25s;
        }

        .cart-item:hover {
            box-shadow: 0 8px 32px rgba(0, 129, 200, .12);
            transform: translateY(-2px);
            border-color: var(--accent);
        }

        .item-image {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
            background: var(--bg);
        }

        .item-details {
            flex: 1;
            min-width: 0;
        }

        .item-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-variants {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            background: var(--accent-light);
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 4px;
            margin-right: 4px;
        }

        .variant-label {
            color: var(--muted);
            font-weight: 500;
        }

        .variant-value {
            color: var(--accent);
            font-weight: 600;
        }

        .item-price {
            margin-top: 10px;
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .item-original-price {
            font-size: 12px;
            font-weight: 400;
            color: #bbb;
            text-decoration: line-through;
        }

        /* ── Item Actions ── */
        .item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            flex-shrink: 0;
        }

        .remove-btn {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1.5px solid #f0c4c4;
            background: #fff5f5;
            color: var(--red);
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
        }

        .remove-btn:hover {
            background: var(--red);
            border-color: var(--red);
            color: white;
        }

        .quantity-control {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .qty-row {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: var(--white);
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border: none;
            background: transparent;
            font-size: 17px;
            color: var(--dark);
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background .2s;
        }

        .quantity-btn:hover {
            background: var(--accent-light);
            color: var(--accent);
        }

        .quantity-input {
            width: 48px;
            height: 36px;
            border: none;
            border-left: 1.5px solid var(--border);
            border-right: 1.5px solid var(--border);
            text-align: center;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            background: var(--white);
            outline: none;
            -moz-appearance: textfield;
        }

        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }

        .update-btn {
            padding: 7px 16px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            width: 100%;
            transition: background .2s;
        }

        .update-btn:hover {
            background: #005FA3;
        }

        /* ── Summary Card ── */
        .cart-summary {
            position: sticky;
            top: 80px;
        }

        .summary-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .summary-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }

        .shipping-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--accent-light);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 500;
            color: var(--accent);
            border: 1px solid var(--accent-mid);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .summary-label {
            color: var(--muted);
        }

        .summary-value {
            font-weight: 600;
            color: var(--dark);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 14px;
            border-top: 1.5px solid var(--border);
        }

        .total-label {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
        }

        .total-value {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--accent);
        }

        .checkout-btn {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: .03em;
            transition: all .25s;
        }

        .checkout-btn:hover {
            background: #005FA3;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(0, 129, 200, .3);
        }

        .continue-shopping {
            width: 100%;
            padding: 12px;
            background: var(--white);
            color: var(--muted);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
        }

        .continue-shopping:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-light);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }

            .cart-item {
                flex-wrap: wrap;
            }

            .item-actions {
                flex-direction: row;
                align-items: center;
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">HuuHieu Shop</div>
            <div class="header-icons">
                <span>🔍</span>
                <span>❤️</span>
                <span>👤</span>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="breadcrumb">
            <a href="#">Trang chủ</a>
            <span>/</span>
            <span>Giỏ hàng</span>
        </div>

        <div class="title-row">
            <button class="btn-back" onclick="history.back()">&#8592;</button>
            <h1 class="page-title">Giỏ Hàng Của Bạn</h1>
        </div>

        <div class="cart-layout">
            <div class="cart-items">
                @if(session('success'))
                    <div class="alert alert-success" style="color: greenyellow">
                        {{ session('success') }}

                </div>@endif
                @if(session('error'))
                    <div class="alert alert-success" style="color: red">
                        {{ session('error') }}

                </div>@endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                @foreach ($cart as $c)
                    @foreach ($c->cartItems as $ct)
                        <div class="cart-item">
                            @foreach($ct->productVariant->variantImages as $vi)
                                <img src="{{ asset('storage/images/variants/' . $vi->image_url) }}" class="item-image">
                            @endforeach

                            <div class="item-details">
                                <div class="item-name">{{ $ct->productVariant->product->name }}</div>

                                @foreach($ct->productVariant->variantAttributes as $attr)
                                    <div class="item-variants">
                                        <span class="variant-label">{{ $attr->attributeValue->attribute->name }}:</span>
                                        <span class="variant-value">{{ $attr->attributeValue->value }}</span>
                                    </div>
                                @endforeach
                                
                                <div class="item-price">
                                    {{ number_format($ct->cost_product) }}đ
                                    <span class="item-original-price">
                                        {{ number_format($ct->productVariant->price->price) }}đ
                                    </span>
                                </div>
                            </div>

                            <div class="item-actions">
                                <!-- Form xóa -->
                                <form action="{{ route('cart.delete', $ct->variant_id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="remove-btn"
                                        onclick="return confirm('Xóa sản phẩm này?')">🗑️</button>
                                </form>

                                <!-- Form cập nhật số lượng -->
                                <form action="{{ route('cart.update') }}" method="POST" class="quantity-control">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="variant_id" value="{{ $ct->variant_id }}">
                                    <div class="qty-row">
                                        <button type="submit" name="action" value="decrease" class="quantity-btn">−</button>
                                        <input type="number" name="quantity" value="{{ $ct->quantity }}" min="1"
                                            class="quantity-input">
                                        <button type="submit" name="action" value="increase" class="quantity-btn">+</button>
                                    </div>
                                    <button type="submit" class="update-btn">Cập nhật</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endforeach

            </div>

            <div class="cart-summary">
                <div class="summary-card">
                    <h3 class="summary-title">Tóm Tắt Đơn Hàng</h3>

                    <div class="shipping-info">
                        <span>🚚</span>
                        <span>Thanh toán sau khi nhận hàng</span>
                    </div>

                    <div>
                        @php $addresses = auth()->user()->addresses; @endphp

                        @if($addresses->isEmpty())
                            <div style="font-size:13px;color:var(--muted)">Chưa có địa chỉ</div>
                        @else
                            @foreach($addresses as $a)
                                <div style="font-size:13px;color:var(--dark);margin-bottom:4px">
                                    📍 {{ $a->ward }}, {{ $a->district }}, {{ $a->province }}
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Tạm tính</span>
                        <span class="summary-value" id="subtotal">{{ number_format($total) }}đ</span>
                    </div>

                    <div class="total-row">
                        <span class="total-label">Tổng cộng</span>
                        <span class="total-value" id="total">{{ number_format($total) }}đ</span>
                    </div>

                    <form method="POST" action="{{ route('cart.checkout') }}">
                        @csrf
                        <input type="hidden" name="total" value="{{ $total }}">
                        <button class="checkout-btn">Thanh Toán</button>
                    </form>

                    <a class="continue-shopping href="{{ route("home") }}" style="text-decoration: none">Tiếp
                        Tục Mua Hàng</a>
                        

                    <a href="{{ route('orders') }}"><button class="continue-shopping">Xem đơn hàng của bạn</button></a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>