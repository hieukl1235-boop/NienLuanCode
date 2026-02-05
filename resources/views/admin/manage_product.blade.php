<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Sản Phẩm - Nhiều Biến Thể</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;

        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            color: #2c3e50;
            font-weight: 600;
        }

        .add-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .product-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            border-bottom: 2px solid #ecf0f1;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 14px;
            vertical-align: top;
        }

        /* STYLE CHO DÒNG SẢN PHẨM CHÍNH */
        .product-row {
            cursor: pointer;
            transition: all 0.3s;
        }

        .product-row:hover {
            background: #f8f9fa;
        }

        .product-row.expanded {
            background: #f0f4ff;
        }

        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #ecf0f1;
        }

        .product-name {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .product-category {
            font-size: 12px;
            color: #7f8c8d;
        }

        /* STYLE CHO CÁC BIẾN THỂ */
        .variants-row {
            display: none;
            background: #fafbfc;
        }

        .variants-row.show {
            display: table-row;
        }

        .variants-container {
            padding: 20px;
        }

        .variant-item {
            display: grid;
            grid-template-columns: 200px 120px 120px 120px 100px 100px 100px 80px;
            gap: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            margin-bottom: 10px;
            align-items: center;
            border: 1px solid #e0e0e0;
        }

        .variant-item:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .variant-name {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .variant-badge {
            padding: 4px 10px;
            background: #e3f2fd;
            color: #1976d2;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .variant-sku {
            font-size: 12px;
            color: #7f8c8d;
            font-family: monospace;
        }

        .price-box {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .price-label {
            font-size: 11px;
            color: #7f8c8d;
        }

        .price-value {
            font-weight: 600;
            font-size: 14px;
        }

        .price-import {
            color: #3498db;
        }

        .price-sell {
            color: #e74c3c;
        }

        .profit-box {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .profit-value {
            color: #27ae60;
            font-weight: 600;
            font-size: 14px;
        }

        .profit-percent {
            font-size: 11px;
            color: #27ae60;
        }

        .stock-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .stock-in {
            background: #d4edda;
            color: #155724;
        }

        .stock-low {
            background: #fff3cd;
            color: #856404;
        }

        .stock-out {
            background: #f8d7da;
            color: #721c24;
        }

        .variant-actions {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .btn-icon {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #1976d2;
        }

        .btn-edit:hover {
            background: #bbdefb;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        .btn-delete:hover {
            background: #ffcdd2;
        }

        .expand-icon {
            display: inline-block;
            transition: transform 0.3s;
            margin-right: 8px;
            font-size: 12px;
        }

        .expand-icon.rotated {
            transform: rotate(90deg);
        }

        .variant-count {
            background: #667eea;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }

        .total-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 10px;
        }

        .summary-item {
            text-align: center;
        }

        .summary-label {
            font-size: 11px;
            color: #7f8c8d;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 700;
            color: #2c3e50;
        }

        @media (max-width: 1200px) {
            .variant-item {
                grid-template-columns: 1fr;
                gap: 10px;
            }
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
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Tổng biến thể</th>
                        <th>Tổng tồn kho</th>
                        <th>Giá bán (min-max)</th>
                        <th>% Giảm giá</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)

                        <tr class="product-row" onclick="toggleVariants('product{{ $p->id }}')">
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <span class="expand-icon" id="icon-product{{ $p->id }}">▶</span>
                                    @foreach($p->productImages as $image)
                                        <img src="{{asset('storage/images/products/' . $image->image_url)}}" alt="Product"
                                            class="product-image">
                                    @endforeach
                                    <div>
                                        <div class="product-name">{{ $p->name }}</div>
                                        <div class="product-category">Danh mục: {{ $p->category->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="variant-count">{{ $p->productVariants->count() }} biến thể</span>
                            </td>
                            @php
                                $sum = 0;
                            @endphp
                            @foreach($p->productVariants as $variant)
                                @php
                                    $sum += $variant->inventory->quantity;
                                @endphp
                            @endforeach
                            <td><strong>{{ $sum }}</strong></td>
                            @php
                                $minPrice = 0;
                                $maxPrice = 0;
                            @endphp
                            @foreach($p->productVariants as $variant)
                                @if($minPrice == 0 || $variant->price->price < $minPrice)
                                    @php
                                        $minPrice = $variant->price->price;
                                    @endphp
                                @endif
                                @if($variant->price->price > $maxPrice)
                                    @php
                                        $maxPrice = $variant->price->price;
                                    @endphp
                                @endif
                            @endforeach
                            @if ($minPrice == $maxPrice)
                                <td><strong>{{number_format($minPrice)}}đ</strong></td>
                            @else
                                <td><strong>{{number_format($minPrice)}} - {{number_format($maxPrice)}}đ</strong></td>
                            @endif
                            @php
                                $maxDiscount = 0;
                                $minDiscount = 0;
                            @endphp
                            @foreach($p->productVariants as $variant)
                                @if($variant->discount_percent > $maxDiscount)
                                    @php
                                        $maxDiscount = $variant->discount_percent;
                                    @endphp
                                @endif
                                @if($variant->discount_percent < $minDiscount)
                                    @php
                                        $minDiscount = $variant->discount_percent;
                                    @endphp
                                @endif

                            @endforeach
                            <td>
                                @if($maxDiscount == 0 && $minDiscount == 0)
                                    <span
                                        style="background: #e8f5e9; color: #2e7d32; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        Không giảm giá
                                    </span>
                                @else
                                    <span
                                        style="background: #fee; color: #c62828; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        -{{$minDiscount }} đến -{{ $maxDiscount}}% 🔥
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px;">
                                    <form action="{{ route('admin.updateProduct', $p->id) }}" method="get">
                                        @csrf
                                        <button class="btn-icon btn-edit" onclick="event.stopPropagation()" name="id"
                                            value="{{ $p->id }}">✏️</button>
                                    </form>
                                    <form action="{{ route('admin.deleteProduct', $p->id) }}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button class="btn-icon btn-delete" onclick="event.stopPropagation()">🗑️</button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        <tr class="variants-row" id="variants-product{{ $p->id }}">
                            <td colspan="6">
                                <div class="variants-container">
                                    @foreach($p->productVariants as $variant)
                                        <div style="margin-bottom: 10px;">
                                            @foreach ($variant->variantAttributes as $attr)
                                                <span class="variant-badge"> {{ $attr->attributeValue->attribute->name }} -
                                                    {{ $attr->attributeValue->value }}</span>
                                            @endforeach
                                        </div>
                                        <div class="variant-item">
                                            <div class="variant-name">
                                                <span class="variant-sku">SKU: {{ $variant->sku }}</span>
                                            </div>

                                            <!-- CỘT GIÁ NHẬP MỚI -->
                                            <div class="price-box">
                                                <span class="price-label">Giá nhập</span>
                                                <span
                                                    class="price-value price-import">{{ number_format($variant->price->cost_price ?? 0) }}</span>
                                            </div>

                                            <div class="price-box">
                                                <span class="price-label">Giá gốc</span>
                                                <span class="price-value"
                                                    style="text-decoration: line-through; color: #95a5a6;">{{ number_format($variant->price->price) }}</span>
                                            </div>
                                            @php

                                                $discountPercent = $variant->discount->discount_percent ?? 0;
                                                $originPrice = $variant->price->price;
                                                $sellPrice = $originPrice - ($originPrice * $discountPercent / 100);
                                            @endphp
                                            <div class="price-box">
                                                <span class="price-label">Giá bán </span>
                                                <span class="price-value price-sell">{{ number_format($sellPrice) }}</span>
                                                <span
                                                    style="color: #e74c3c; font-size: 11px; font-weight: 600;">-{{$discountPercent ?? 0}}%🔥</span>
                                            </div>
                                            @php
                                                $costPrice = $variant->price->cost_price ?? 0;
                                                $profit = $sellPrice - $costPrice;

                                                $percentProfit = $costPrice > 0
                                                    ? ($profit * 100 / $costPrice)
                                                    : 0;
                                            @endphp

                                            <div class="profit-box">
                                                <span class="price-label">Lợi nhuận</span>
                                                <span class="profit-value">{{ number_format($profit) }}đ</span>
                                                <span class="profit-percent">(+{{ number_format($percentProfit) }}%)</span>
                                            </div>
                                            <span class="stock-badge stock-in">{{ $variant->inventory->quantity }}</span>
                                            @if($variant->status == 'active')
                                                <span class="stock-badge stock-in">Đang bán</span>
                                            @else
                                                <span class="stock-badge stock-out">Ngừng bán</span>
                                            @endif
                                            <div class="variant-actions">

                                                <button class="btn-icon btn-edit">✏️</button>


                                                <button class="btn-icon btn-delete">🗑️</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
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