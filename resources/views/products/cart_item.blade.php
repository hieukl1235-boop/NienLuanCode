<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chọn biến thể sản phẩm</title>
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
            --bg:           #EBF8FF;
            --white:        #FFFFFF;
            --dark:         #0A2540;
            --accent:       #0081C8;
            --accent-light: #D6F1FC;
            --accent-mid:   #B8DFF2;
            --muted:        #4A7A9B;
            --border:       #B8DFF2;
            --red:          #E8293A;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            padding: 32px 16px;
            display: flex;
            align-items: flex-start;
            justify-content: center;
        }

        .variant-container {
            max-width: 900px;
            width: 100%;
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 16px 56px rgba(0, 129, 200, .12);
        }

        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Image Section ── */
        .image-section {
            background: var(--bg);
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            border-right: 1px solid var(--border);
        }

        .main-image {
            width: 100%;
            aspect-ratio: 1;
            border-radius: 14px;
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--border);
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .main-image:hover img {
            transform: scale(1.04);
        }

        .thumbnail-list {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }

        .thumbnail-list::-webkit-scrollbar { display: none; }

        .thumbnail {
            flex-shrink: 0;
            width: 68px;
            height: 68px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all .2s;
        }

        .thumbnail:hover { border-color: var(--accent-mid); }

        .thumbnail.active {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--white), 0 0 0 4px var(--accent);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── Info Section ── */
        .info-section {
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
        }

        .product-info {
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .product-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .product-price {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--accent);
        }

        /* ── Variant Section ── */
        .variant-section { margin-bottom: 20px; }

        .variant-section > label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .variant-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .variant-option { position: relative; }
        .variant-option input { display: none; }

        /* Label with image */
        .variant-option label {
            display: block;
            cursor: pointer;
            transition: all .25s;
        }

        .variant-option label img {
            width: 68px;
            height: 68px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--border);
            transition: all .25s;
        }

        .variant-option label:hover img { border-color: var(--accent-mid); }

        .variant-option input:checked + label img {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--white), 0 0 0 4px var(--accent);
            transform: scale(1.04);
        }

        /* Label text only */
        .variant-option label:not(:has(img)) {
            padding: 9px 18px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            background: var(--white);
            color: var(--dark);
        }

        .variant-option label:not(:has(img)):hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-light);
        }

        .variant-option input:checked + label:not(:has(img)) {
            border-color: var(--accent);
            background: var(--accent);
            color: var(--white);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 129, 200, .25);
        }

        /* ── Quantity ── */
        .quantity-box {
            display: inline-flex;
            align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: var(--white);
            margin-top: 6px;
        }

        .quantity-box button {
            width: 42px;
            height: 42px;
            border: none;
            background: transparent;
            font-size: 18px;
            cursor: pointer;
            color: var(--dark);
            font-family: 'DM Sans', sans-serif;
            transition: background .2s;
        }

        .quantity-box button:hover {
            background: var(--accent-light);
            color: var(--accent);
        }

        .quantity-box input {
            width: 56px;
            height: 42px;
            border: none;
            border-left: 1.5px solid var(--border);
            border-right: 1.5px solid var(--border);
            text-align: center;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--dark);
            background: var(--white);
            outline: none;
            -moz-appearance: textfield;
        }

        .quantity-box input::-webkit-outer-spin-button,
        .quantity-box input::-webkit-inner-spin-button { -webkit-appearance: none; }

        /* ── Footer Buttons ── */
        .footer {
            display: flex;
            gap: 12px;
            margin-top: auto;
            padding-top: 24px;
        }

        .footer button,
        .footer a {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            transition: all .25s;
            letter-spacing: .02em;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel {
            background: var(--white);
            color: var(--muted);
            border: 1.5px solid var(--border) !important;
        }

        .btn-cancel:hover {
            background: var(--accent-light);
            border-color: var(--accent) !important;
            color: var(--accent);
        }

        .btn-add {
            background: var(--accent);
            color: var(--white);
        }

        .btn-add:hover {
            background: #005FA3;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(0, 129, 200, .3);
        }

        /* ── Responsive ── */
        @media (max-width: 680px) {
            .product-layout { grid-template-columns: 1fr; }
            .image-section { border-right: none; border-bottom: 1px solid var(--border); }
            .info-section { padding: 24px 20px; }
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
                        <img id="mainImage" src="{{ asset('storage/images/products/' . $img->image_url) }}"
                            alt="{{ $products->name }}">
                    </div>
                @endforeach
                <div class="thumbnail-list">
                    @foreach($products->productVariants as $variant)
                        @foreach($variant->variantImages as $vi)
                            <div class="thumbnail"
                                onclick="changeMainImage(this, '{{ asset('storage/images/variants/' . $vi->image_url) }}')">
                                <img src="{{ asset('storage/images/variants/' . $vi->image_url) }}" alt="Biến thể">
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
                        <p class="product-price"></p>
                    </div>

                    @foreach($products->productVariants as $variant)
                        <div class="variant-section">
                            <div class="variant-options">
                                <div class="variant-option">
                                    <input type="radio" name="variant_id" value="{{ $variant->id }}"
                                        id="var-{{ $variant->id }}" data-price="{{ $variant->getPriceVarAttribute() }}"
                                        data-image="{{ $variant->image ?? '' }}" required>

                                    <label for="var-{{ $variant->id }}" onclick="updateVariant(this)">
                                        <span>
                                            {{ $variant->variantAttributes
                                                ->pluck('attributeValue.value')
                                                ->implode(' - ') }}
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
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
                        <a href="{{ route('home') }}" class="btn-cancel">Hủy</a>
                        <button type="submit" class="btn-add">🛒 Thêm vào giỏ</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        function changeMainImage(thumbnail, imageUrl) {
            document.getElementById('mainImage').src = imageUrl;
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        function updateVariant(label) {
            const input = label.previousElementSibling;
            const imageUrl = input.dataset.image;
            const price = input.dataset.price;
            if (imageUrl) document.getElementById('mainImage').src = imageUrl;
            const priceBox = document.querySelector('.product-price');
            if (price && priceBox) priceBox.innerText = Number(price).toLocaleString() + 'đ';
        }

        document.querySelectorAll('input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', function () {
                const price = this.dataset.price;
                const priceBox = document.querySelector('.product-price');
                if (price && priceBox) priceBox.innerText = Number(price).toLocaleString() + 'đ';
            });
        });

        function changeQty(step) {
            const input = document.getElementById('qty');
            let val = parseInt(input.value) + step;
            if (val < 1) val = 1;
            input.value = val;
        }
    </script>
</body>

</html> 