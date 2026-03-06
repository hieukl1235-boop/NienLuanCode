<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng - Văn Phòng Phẩm</title>
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
</head>

<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">
                📚 VPP Store
            </div>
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

        <h1 class="page-title">Giỏ Hàng Của Bạn</h1>

        <div class="cart-layout">
            <div class="cart-items">

                @foreach ($cart as $c)
                    @foreach ($c->cartItems as $ct)

                        <div class="cart-item">
                            @foreach($ct->productVariant->variantImages as $vi)
                                <img src="{{ url('/images/' . $vi->image_url) }}" class="item-image">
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
                                        {{ number_format($ct->productVariant->price->price) }} đ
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

                                    <button type="submit" name="action" value="decrease" class="quantity-btn">-</button>
                                    <input type="number" name="quantity" value="{{ $ct->quantity }}" min="1"
                                        class="quantity-input">
                                    <button type="submit" name="action" value="increase" class="quantity-btn">+</button>
                                    <button type="submit"
                                        style="padding: 8px 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; margin-top: 8px; width: 100%;">Cập
                                        nhật</button>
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

                    <div class="summary-row">
                        <span class="summary-label">Tạm tính</span>
                        <span class="summary-value" id="subtotal">{{ number_format($total) }}đ</span>
                    </div>

                    {{-- <div class="summary-row">
                        <span class="summary-label">Phí vận chuyển</span>
                        <span class="summary-value" id="shipping">30.000đ</span>
                    </div> --}}

                    {{-- <div class="summary-row">
                        <span class="summary-label">Giảm giá</span>
                        <span class="summary-value" style="color: #27ae60;" id="discount">-50.000đ</span>
                    </div> --}}

                    {{-- <div class="discount-code">
                        <div class="discount-input-group">
                            <input type="text" class="discount-input" placeholder="Nhập mã giảm giá">
                            <button class="apply-btn">Áp dụng</button>
                        </div>
                    </div> --}}

                    <div class="total-row">
                        <span class="total-label">Tổng cộng</span>
                        <span class="total-value" id="total">{{ number_format($total) }}đ</span>
                    </div>
                    <form method="POST" action="{{ route('cart.checkout') }}" >
                        @csrf
                        <input type="hidden" name="total" value="{{ $total }}">
                        <button class="checkout-btn">Thanh Toán</button>
                    </form>

                  
                    <button class="continue-shopping">Tiếp Tục Mua Hàng</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>