<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chọn biến thể sản phẩm</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .variant-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .3);
        }

        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        /* Image Section */
        .image-section {
            background: #f8f9fa;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .main-image {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 15px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .1);
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .main-image:hover img {
            transform: scale(1.05);
        }

        .thumbnail-list {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 5px;
        }

        .thumbnail {
            flex-shrink: 0;
            width: 80px;
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .thumbnail:hover {
            border-color: #667eea;
        }

        .thumbnail.active {
            border-color: #667eea;
            box-shadow: 0 0 0 2px white, 0 0 0 4px #667eea;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Info Section */
        .info-section {
            padding: 40px;
            display: flex;
            flex-direction: column;
        }

        .product-info {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .product-info h2 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .product-price {
            font-size: 32px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .variant-section {
            margin-bottom: 25px;
        }

        .variant-section>label {
            display: block;
            font-weight: 600;
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 12px;
        }

        .variant-options {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .variant-option {
            position: relative;
        }

        .variant-option input {
            display: none;
        }

        /* Variant label với ảnh */
        .variant-option label {
            display: block;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        /* Nếu có ảnh trong label */
        .variant-option label img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .variant-option input:checked+label img {
            border-color: #667eea;
            box-shadow: 0 0 0 2px white, 0 0 0 5px #667eea;
            transform: scale(1.05);
        }

        .variant-option label:hover img {
            border-color: #667eea;
        }

        /* Nếu không có ảnh (text only) */
        .variant-option label:not(:has(img)) {
            padding: 10px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-weight: 500;
            background: white;
        }

        .variant-option input:checked+label:not(:has(img)) {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .variant-option label:not(:has(img)):hover {
            border-color: #667eea;
        }

        .quantity-box {
            display: inline-flex;
            align-items: center;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }

        .quantity-box button {
            width: 45px;
            height: 45px;
            border: none;
            background: #f8f9fa;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #2c3e50;
            font-weight: bold;
        }

        .quantity-box button:hover {
            background: #667eea;
            color: white;
        }

        .quantity-box input {
            width: 60px;
            height: 45px;
            border: none;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
        }

        .footer {
            display: flex;
            gap: 15px;
            margin-top: auto;
        }

        .footer button {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-cancel {
            background: #f8f9fa;
            color: #2c3e50;
            border: 2px solid #e0e0e0;
        }

        .btn-cancel:hover {
            background: #e9ecef;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
        }

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-layout {
                grid-template-columns: 1fr;
            }

            .image-section {
                padding: 20px;
            }

            .info-section {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <div class="variant-container">


        <div class="product-layout">
            <!-- Image Section -->
            <div class="image-section">
                @foreach($products->productImages as $img)
                    <div class="main-image">
                        <img id="mainImage" src="{{ url('/images/' . $img->image_url) }}" alt="{{ $products->name }}">
                    </div>
                @endforeach
                <div class="thumbnail-list">
                    <!-- Thumbnail cho ảnh chính -->
                    <div class="thumbnail active"
                        onclick="changeMainImage(this, '{{ url('/images/' . $img->image_url) }}')">
                        <img src="{{ url('/images/' . $img->image_url) }}" alt="Ảnh chính">
                    </div>
                    <!-- Thumbnail cho các biến thể có ảnh -->
                    @foreach($products->productVariants as $variant)
                        @foreach($variant->variantImages as $vi)

                            <div class="thumbnail" onclick="changeMainImage(this, '{{ url('/images/' . $vi->image_url) }}')">
                                <img src="{{ url('/images/' . $vi->image_url) }}" alt="Biến thể">
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>

            <!-- Info Section -->
            <div class="info-section">
                <form action="{{ route('insert_to_cart') }}" method="POST">
                    @csrf

                    <div class="product-info">
                        <h2>{{ $products->name }}</h2>
                        <p class="product-price">{{ number_format($products->price->final) }}đ</p>
                    </div>

                    @foreach($products->productVariants as $variant)
                        @foreach($variant->variantAttributes as $v)
                            <div class="variant-section">
                                {{-- <label>{{ $v->attributeValue->attribute->name }}</label> --}}
                                <div class="variant-options">
                                    <div class="variant-option">
                                        <input type="radio" name="variant_id" value="{{ $variant->id }}"
                                            id="var-{{ $variant->id }}" data-price="{{ $variant->getPriceVarAttribute()  }}"
                                            data-image="{{ $variant->image ?? '' }}" required>
                                        <label for="var-{{ $variant->id }}" onclick="updateVariant(this)">
                                            @if($variant->variantImages->count() > 0)   
                                                @foreach($variant->variantImages as $vi)
                                                    @if($vi->image_url)
                                                        <img src="{{ url('/images/' . $vi->image_url) }}"
                                                            alt="{{ $v->attributeValue->value }}">
                                                    @endif
                                                @endforeach
                                            @else
                                                <span>{{ $v->attributeValue->attribute->name }}:
                                                    {{ $v->attributeValue->value }}</span>
                                            @endif

                                        </label>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach

                    <div class="variant-section">
                        <label>Số lượng</label>
                        <div class="quantity-box">
                            <button type="button" onclick="changeQty(-1)">−</button>
                            <input type="number" id="qty" value="1" min="1" name="quantity" readonly>
                            <button type="button" onclick="changeQty(1)">+</button>
                        </div>
                    </div>

                    <div class="footer">
                        <button type="reset" class="btn-cancel">Hủy</button>
                        <button type="submit" class="btn-add">Thêm vào giỏ</button>
                    </div>
                </form>
            </div>

        </div>


    </div>

    <script>
        // Thay đổi ảnh chính khi click thumbnail
        function changeMainImage(thumbnail, imageUrl) {
            document.getElementById('mainImage').src = imageUrl;

            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        // Cập nhật khi chọn biến thể
        function updateVariant(label) {
            const input = label.previousElementSibling;
            const imageUrl = input.dataset.image;
            const price = input.dataset.price;

            // Update main image nếu có
            if (imageUrl) {
                document.getElementById('mainImage').src = imageUrl;
            }

            // Update price
            const priceBox = document.querySelector('.product-price');
            if (price && priceBox) {
                priceBox.innerText = Number(price).toLocaleString() + 'đ';
            }
        }

        // Thay đổi giá khi chọn radio
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function () {
                const price = this.dataset.price;
                const priceBox = document.querySelector('.product-price');
                if (price && priceBox) {
                    priceBox.innerText = Number(price).toLocaleString() + 'đ';
                }
            });
        });

        // Thay đổi số lượng
        function changeQty(step) {
            const input = document.getElementById('qty');
            let val = parseInt(input.value) + step;
            if (val < 1) val = 1;
            input.value = val;
        }
    </script>

</body>

</html>