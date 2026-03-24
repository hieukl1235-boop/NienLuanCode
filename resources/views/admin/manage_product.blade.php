<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Sản Phẩm</title>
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
            --bg: #F2F8F3;
            --white: #FFFFFF;
            --dark: #162418;
            --accent: #2A7A3B;
            --accent-light: #E4F4E7;
            --accent-mid: #C2E3C8;
            --muted: #5C7A62;
            --border: #D0E8D5;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
        }

        /* ── Header ── */
        .header {
            background: var(--accent);
            padding: 0;
            box-shadow: 0 2px 12px rgba(42, 122, 59, .25);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── Container ── */
        .container {
            max-width: 1400px;
            margin: 32px auto;
            padding: 0 24px;
        }

        /* ── Page Header ── */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
        }

        .add-btn {
            padding: 11px 22px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all .25s;
            letter-spacing: .02em;
        }

        .add-btn:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(42, 122, 59, .3);
        }

        /* ── Alert ── */
        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* ── Table wrapper ── */
        .product-table {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(42, 122, 59, .07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--accent-light);
        }

        th {
            padding: 14px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1.5px solid var(--border);
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ── Product Row ── */
        .product-row {
            cursor: pointer;
            transition: background .2s;
        }

        .product-row:hover {
            background: var(--accent-light);
        }

        .product-row.expanded {
            background: #ddf0e2;
        }

        .product-image {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
        }

        .product-name {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 3px;
            font-size: 14px;
        }

        .product-category {
            font-size: 12px;
            color: var(--muted);
        }

        .expand-icon {
            display: inline-block;
            transition: transform .25s;
            color: var(--muted);
            font-size: 11px;
            margin-right: 8px;
        }

        .expand-icon.rotated {
            transform: rotate(90deg);
        }

        .variant-count {
            background: var(--accent);
            color: var(--white);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }

        /* ── Badges ── */
        .badge-no-discount {
            background: var(--accent-light);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-discount {
            background: #fef2f2;
            color: #b91c1c;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* ── Action Buttons ── */
        .btn-icon {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all .2s;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-edit {
            background: var(--accent-light);
            color: var(--accent);
            border: 1px solid var(--accent-mid);
        }

        .btn-edit:hover {
            background: var(--accent-mid);
        }

        .btn-delete {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        /* ── Variants Row ── */
        .variants-row {
            display: none;
            background: #f6fbf6;
        }

        .variants-row.show {
            display: table-row;
        }

        .variants-container {
            padding: 16px 20px 20px;
        }

        .variant-group {
            margin-bottom: 14px;
        }

        .variant-attrs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 8px;
        }

        .variant-badge {
            padding: 4px 12px;
            background: var(--accent-light);
            color: var(--accent);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid var(--accent-mid);
        }

        .variant-item {
            display: grid;
            grid-template-columns: 200px 130px 130px 140px 130px 90px 90px 80px;
            gap: 12px;
            padding: 14px 16px;
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--border);
            align-items: center;
            transition: box-shadow .2s;
        }

        .variant-item:hover {
            box-shadow: 0 4px 16px rgba(42, 122, 59, .1);
        }

        .variant-sku {
            font-size: 12px;
            color: var(--muted);
            font-family: monospace;
            background: var(--bg);
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .price-box {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .price-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .price-value {
            font-weight: 700;
            font-size: 13.5px;
        }

        .price-import {
            color: #1d6fa4;
        }

        .price-original {
            color: #aaa;
            text-decoration: line-through;
        }

        .price-sell {
            color: #b91c1c;
        }

        .price-discount-tag {
            font-size: 10.5px;
            font-weight: 700;
            color: #b91c1c;
        }

        .profit-box {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .profit-value {
            color: var(--accent);
            font-weight: 700;
            font-size: 13.5px;
        }

        .profit-percent {
            font-size: 11px;
            color: var(--accent);
        }

        .stock-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .stock-in {
            background: var(--accent-light);
            color: var(--accent);
        }

        .stock-low {
            background: #fffbeb;
            color: #b45309;
        }

        .stock-out {
            background: #fef2f2;
            color: #b91c1c;
        }

        .variant-actions {
            display: flex;
            gap: 6px;
            justify-content: center;
        }

        @media (max-width: 1200px) {
            .variant-item {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .variant-item {
                grid-template-columns: 1fr;
            }

            th,
            td {
                padding: 10px 12px;
            }
        }

        .btn-add-variant {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            padding: 8px 16px;
            border-radius: 9px;
            border: 1.5px dashed var(--accent-mid);
            background: var(--accent-light);
            color: var(--accent);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }

        .btn-add-variant:hover {
            background: var(--accent-mid);
            border-color: var(--accent);
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-content">
            <div class="logo">📦 Quản Lý Sản Phẩm</div>
        </div>
    </header>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Danh Sách Sản Phẩm</h1>
            <form action="{{ route('admin.insert_products') }}" method="get">
                <button class="add-btn">➕ Thêm Sản Phẩm</button>
            </form>
        </div>

        <div class="product-table">
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Tổng biến thể</th>
                        <th>Tổng tồn kho</th>
                        <th>Giá bán (min–max)</th>
                        <th>% Giảm giá</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr class="product-row" onclick="toggleVariants('product{{ $p->id }}')">
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <span class="expand-icon" id="icon-product{{ $p->id }}">▶</span>
                                    @foreach($p->productImages as $image)
                                        <img src="{{ asset('storage/images/products/' . $image->image_url) }}" alt="Product"
                                            class="product-image">
                                    @endforeach
                                    <div>
                                        <div class="product-name">{{ $p->name }}</div>
                                        <div class="product-category">{{ $p->category->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="variant-count">{{ $p->productVariants->count() }} biến thể</span>
                            </td>
                            @php $sum = 0; @endphp
                            @foreach($p->productVariants as $variant)
                                @php $sum += $variant->inventory->quantity; @endphp
                            @endforeach
                            <td><strong>{{ $sum }}</strong></td>

                            @php $minPrice = 0;
                            $maxPrice = 0; @endphp
                            @foreach($p->productVariants as $variant)
                                @if($minPrice == 0 || $variant->price->cost_price < $minPrice)
                                    @php $minPrice = $variant->price->cost_price; @endphp
                                @endif
                                @if($variant->price->cost_price > $maxPrice)
                                    @php $maxPrice = $variant->price->cost_price; @endphp
                                @endif
                            @endforeach
                            <td>
                                <strong>
                                    @if($minPrice == $maxPrice)
                                        {{ number_format($minPrice) }}đ
                                    @else
                                        {{ number_format($minPrice) }} – {{ number_format($maxPrice) }}đ
                                    @endif
                                </strong>
                            </td>

                            @php $maxDiscount = 0;
                            $minDiscount = 0; @endphp
                            @foreach($p->productVariants as $variant)
                                @if($variant->discount_percent > $maxDiscount)
                                    @php $maxDiscount = $variant->discount_percent; @endphp
                                @endif
                                @if($variant->discount_percent < $minDiscount)
                                    @php $minDiscount = $variant->discount_percent; @endphp
                                @endif
                            @endforeach
                            <td>
                                @if($maxDiscount == 0 && $minDiscount == 0)
                                    <span class="badge-no-discount">Không giảm giá</span>
                                @else
                                    <span class="badge-discount">-{{ $minDiscount }} đến -{{ $maxDiscount }}% 🔥</span>
                                @endif
                            </td>

                            <td>
                                <div style="display:flex;gap:8px;">
                                    <form action="{{ route('admin.updateProduct', $p->id) }}" method="get">
                                        @csrf
                                        <button class="btn-icon btn-edit" onclick="event.stopPropagation()" name="id"
                                            value="{{ $p->id }}">✏️</button>
                                    </form>
                                    <form action="{{ route('admin.deleteProduct', $p->id) }}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button class="btn-icon btn-delete"
                                            onclick="event.stopPropagation(); return confirm('Bạn có muốn xóa sản phẩm này?')">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <tr class="variants-row" id="variants-product{{ $p->id }}">
                            <td colspan="6">
                                <div class="variants-container">
                                    @foreach($p->productVariants as $variant)
                                        <div class="variant-group">
                                            <div class="variant-attrs">
                                                @foreach($variant->variantAttributes as $attr)
                                                    <span class="variant-badge">{{ $attr->attributeValue->attribute->name }} –
                                                        {{ $attr->attributeValue->value }}</span>
                                                @endforeach
                                            </div>
                                            <div class="variant-item">
                                                <div>
                                                    <span class="variant-sku">SKU: {{ $variant->sku }}</span>
                                                </div>

                                                <div class="price-box">
                                                    <span class="price-label">Giá nhập</span>
                                                    <span
                                                        class="price-value price-import">{{ number_format($variant->price->price ?? 0) }}đ</span>
                                                </div>

                                                <div class="price-box">
                                                    <span class="price-label">Giá gốc</span>
                                                    <span
                                                        class="price-value price-original">{{ number_format($variant->price->cost_price) }}đ</span>
                                                </div>

                                                @php
                                                    $discountPercent = $variant->discount->discount_percent ?? 0;
                                                    $originPrice = $variant->price->cost_price;
                                                    $sellPrice = $originPrice - ($originPrice * $discountPercent / 100);
                                                @endphp
                                                <div class="price-box">
                                                    <span class="price-label">Giá bán</span>
                                                    <span class="price-value price-sell">{{ number_format($sellPrice) }}đ</span>
                                                    @if($discountPercent > 0)
                                                        <span class="price-discount-tag">-{{ $discountPercent }}% 🔥</span>
                                                    @endif
                                                </div>

                                                @php
                                                    $costPrice = $variant->price->price ?? 0;
                                                    $profit = $sellPrice - $costPrice;
                                                    $percentProfit = $costPrice > 0 ? ($profit * 100 / $costPrice) : 0;
                                                @endphp
                                                <div class="profit-box">
                                                    <span class="price-label">Lợi nhuận</span>
                                                    <span class="profit-value">{{ number_format($profit) }}đ</span>
                                                    <span class="profit-percent">(+{{ number_format($percentProfit) }}%)</span>
                                                </div>

                                                <span class="stock-badge stock-in">{{ $variant->inventory->quantity }}
                                                    cái</span>

                                                @if($variant->status == 'active')
                                                    <span class="stock-badge stock-in">Đang bán</span>
                                                @else
                                                    <span class="stock-badge stock-out">Ngừng bán</span>
                                                @endif

                                                <div class="variant-actions">
                                                    {{-- <button class="btn-icon btn-edit">✏️</button> --}}
                                                    <form action="{{ route('admin.test', $variant->id) }}" method="post">
                                                        @csrf
                                                         @method('DELETE')
                                                    <button class="btn-icon btn-delete"
                                                        onclick="return confirm('Bạn có muốn xóa biến thể này này?')">🗑️</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="variants-container">       
                                        </div>
                                    @endforeach
                               </div> <a href="{{ route('admin.formAddVariant',$p->id) }}" class="btn-add-variant">
                                                <button type="submit" class="btn-add-variant">
                                                    ➕ Thêm biến thể
                                                </button>
                                            </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleVariants(productId) {
            const variantsRow = document.getElementById('variants-' + productId);
            const icon = document.getElementById('icon-' + productId);
            const productRow = event.currentTarget;

            if (variantsRow.classList.contains('show')) {
                variantsRow.classList.remove('show');
                icon.classList.remove('rotated');
                productRow.classList.remove('expanded');
            } else {
                variantsRow.classList.add('show');
                icon.classList.add('rotated');
                productRow.classList.add('expanded');
            }
        }
    </script>
</body>

</html>