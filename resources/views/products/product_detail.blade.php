<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Sản Phẩm</title>
    <link rel="stylesheet" href="{{ asset('css/product_detail.css') }}">
    <style>
        .image-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .image-grid img {
            width: 100%;
            border-radius: 6px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="#">Trang chủ</a>
        <span>/</span>
        <a href="#">Bút viết</a>
        <span>/</span>
        <span>{{ $p->name }}</span>
    </div>

    <!-- Product Detail -->
    <div class="product-detail">

        <!-- Gallery: hiện nhiều ảnh -->
        <div class="product-gallery">
            <div class="image-grid">
                @foreach($p->productVariants as $pv)
                    @foreach($pv->variantImages as $vi)
                        <image src="{{ asset('images/'. $vi -> image_url) }}"></image>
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

            <!-- Price -->
            <div class="price-section">
                <span class="current-price">{{ number_format($p->price->final) }}</span>
                <span class="original-price">{{ number_format($p->price->original) }}</span>
                <span class="discount-badge">-{{ $p->price->discount }}%</span>
            </div>

            <!-- Variant -->
            <div class="variant-section">
                {{-- <div class="variant-label">
                    @foreach($attributeNames as $s)
                        <div class="variant-option active">
                            <span>{{ $s }}</span>
                        </div>
                    @endforeach
                </div> --}}
                <div class="variant-options">
                    @foreach($p->Productvariants as $ps)
                        @foreach ($ps->variantAttributes as $va)
                            <div class="variant-option active">
                                <span>{{ $va->attributeValue->value }}</span>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>

            <!-- Quantity -->
            <div class="quantity-section">
                <span class="quantity-label">Số lượng:</span>
                <div class="quantity-selector">
                    <button onclick="decreaseQuantity()">-</button>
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

            <!-- Info -->
            <div class="variant-section">
                <div>
                    <div><strong>Danh mục:</strong> {{ $p->category->name }}</div>
                    <div><strong>Trạng thái:</strong>
                        @if($p->status == 'active')
                            Còn hàng
                        @else
                            Hết hàng
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Description -->
    <div class="product-description">
        <h2>Mô tả sản phẩm</h2>
        <p>{{ $p->description }}</p>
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
