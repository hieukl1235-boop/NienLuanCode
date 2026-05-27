<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý khuyến mãi</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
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
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); padding: 28px 24px 60px; }

        .page-header { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
        .back-btn {
            width: 38px; height: 38px; border-radius: 10px;
            border: 1.5px solid var(--border); background: var(--white);
            color: var(--accent); font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all .2s;
        }
        .back-btn:hover { background: var(--accent); color: var(--white); border-color: var(--accent); }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; flex: 1; }
        .btn-add {
            padding: 9px 18px; border-radius: 10px; background: var(--accent);
            color: var(--white); border: none; font-family: 'DM Sans', sans-serif;
            font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background .2s;
        }
        .btn-add:hover { background: #1f5e2c; }

        .table-wrap { background: var(--white); border-radius: 14px; border: 1px solid var(--border); overflow-x: auto; box-shadow: 0 4px 20px rgba(42,122,59,.07); }
        table { width: 100%; border-collapse: collapse; min-width: 560px; }
        thead { background: var(--accent-light); }
        th { padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: var(--muted); border-bottom: 1.5px solid var(--border); white-space: nowrap; }
        td { padding: 12px 16px; border-bottom: 1px solid var(--border); font-size: 13.5px; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #f4faf5; }

        .product-row td { background: var(--accent-light); font-weight: 700; font-size: 13.5px; color: var(--accent); padding: 10px 16px; border-bottom: 1px solid var(--border); }
        .variant-row td:first-child { padding-left: 32px; }

        .variant-badge { display: inline-block; background: var(--accent-light); color: var(--accent); border-radius: 6px; padding: 2px 10px; font-size: 12.5px; font-weight: 600; margin-right: 4px; }
        .price-old { font-size: 12px; color: var(--muted); text-decoration: line-through; }
        .price-new { font-weight: 700; color: var(--dark); font-size: 14px; }
        .discount-val { font-family: 'Playfair Display', serif; font-size: 15px; font-weight: 700; color: #b91c1c; }
        .date-text { font-size: 12.5px; color: var(--muted); }
        .btn-delete { padding: 4px 11px; border-radius: 7px; font-size: 12px; font-weight: 600; border: 1.5px solid #fecaca; background: #fef2f2; color: #b91c1c; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .15s; }
        .btn-delete:hover { background: #fecaca; }

        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(22,36,24,.5); z-index: 100; align-items: center; justify-content: center; }
        .modal-overlay.open { display: flex; }
        .modal { background: var(--white); border-radius: 16px; width: 100%; max-width: 420px; margin: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,.2); animation: slideUp .2s ease; }
        @keyframes slideUp { from { transform: translateY(16px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-head { background: var(--accent); padding: 18px 22px; display: flex; align-items: center; justify-content: space-between; }
        .modal-head h2 { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--white); }
        .modal-close { background: transparent; border: none; color: rgba(255,255,255,.7); font-size: 22px; cursor: pointer; }
        .modal-close:hover { color: var(--white); }
        .modal-body { padding: 22px; display: flex; flex-direction: column; gap: 14px; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--muted); }
        .field input, .field select { padding: 10px 13px; border-radius: 9px; border: 1.5px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 14px; color: var(--dark); outline: none; transition: border-color .2s; }
        .field input:focus, .field select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(42,122,59,.1); }
        .modal-footer { padding: 0 22px 22px; display: flex; gap: 10px; justify-content: flex-end; }
        .btn-cancel { padding: 9px 18px; border-radius: 9px; border: 1.5px solid var(--border); background: var(--white); color: var(--muted); font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 600; cursor: pointer; }
        .btn-cancel:hover { background: var(--bg); }
        .btn-save { padding: 9px 20px; border-radius: 9px; border: none; background: var(--accent); color: var(--white); font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 600; cursor: pointer; }
        .btn-save:hover { background: #1f5e2c; }
    </style>
</head>
<body>

    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>🏷️ Quản lý khuyến mãi</h1>
        <button class="btn-add" onclick="document.getElementById('addModal').classList.add('open')">➕ Thêm</button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Sản phẩm / Biến thể</th>
                    <th>Giá bán chưa giảm</th>
                    <th>Giảm</th>
                    <th>Giá sau giảm</th>
                    <th>Hạn dùng</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($discounts as $discount)
                    <tr class="product-row">
                        <td colspan="6">📦 {{ $discount->productVariants->product->name }}</td>
                    </tr>
                    <tr class="variant-row">
                        <td>
                            @foreach($discount->productVariants->variantAttributes as $attr)
                                <span class="variant-badge">{{ $attr->attributeValue->value }}</span>
                            @endforeach
                        </td>
                        <td><span class="price-old">{{ number_format($discount->productVariants->price->price) }}đ</span></td>
                        <td><span class="discount-val">{{ $discount->discount_percent }}%</span></td>
                        <td>
                            <span class="price-new">
                                {{ number_format($discount->productVariants->price->price * (1 - $discount->discount_percent / 100)) }}đ
                            </span>
                        </td>
                        <td><span class="date-text">{{ \Carbon\Carbon::parse($discount->end_date)->format('d/m/Y') }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.delete_discount', $discount->id) }}"
                                onsubmit="return confirm('Xóa khuyến mãi này?')">
                                @csrf
                            
                                <button type="submit" class="btn-delete">🗑 Xóa</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal thêm -->
    <div class="modal-overlay" id="addModal">
        <div class="modal">
            <div class="modal-head">
                <h2>🏷️ Thêm khuyến mãi</h2>
                <button class="modal-close" onclick="document.getElementById('addModal').classList.remove('open')">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.insert_discount') }}">
                @csrf
                <div class="modal-body">
                    <div class="field">
                        <label>Biến thể sản phẩm</label>
                        <select name="product_variant_id">
                            <option value="">-- Chọn biến thể --</option>
                            @foreach($variants as $variant)
                                <option value="{{ $variant->id }}">
                                    {{ $variant->product->name }} —
                                    @foreach($variant->variantAttributes as $attr)
                                        {{ $attr->attributeValue->value }}{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Giảm giá (%)</label>
                        <input type="number" name="discount_percent" min="0" max="100" placeholder="VD: 20">
                    </div>
                    <div class="field">
                        <label>Hạn sử dụng</label>
                        <input type="date" name="end_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('addModal').classList.remove('open')">Hủy</button>
                    <button type="submit" class="btn-save">💾 Lưu</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('addModal').addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('open');
        });
    </script>

</body>
</html>