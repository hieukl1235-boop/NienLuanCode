<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
            padding: 36px 20px 64px;
        }

        .container {
            max-width: 860px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 8px 36px rgba(42,122,59,.09);
            overflow: hidden;
        }

        /* ── Form Header ── */
        .form-header {
            background: var(--accent);
            padding: 24px 32px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .form-header .back-btn {
            width: 36px; height: 36px;
            border-radius: 9px;
            border: 1.5px solid rgba(255,255,255,.35);
            background: transparent;
            color: var(--white);
            font-size: 18px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
            flex-shrink: 0;
        }
        .form-header .back-btn:hover { background: rgba(255,255,255,.15); }
        .form-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--white);
        }

        /* ── Form Body ── */
        .form-body { padding: 32px; }

        /* ── Section ── */
        .section {
            margin-bottom: 28px;
        }
        .section-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 1.5px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ── Fields ── */
        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--dark);
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background: var(--white);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            margin-bottom: 14px;
        }
        input:focus, textarea:focus, select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,122,59,.1);
        }
        textarea { resize: vertical; min-height: 90px; }
        select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%235C7A62' d='M6 8L0 0h12z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; }

        input[type="file"] {
            padding: 8px 12px;
            background: var(--bg);
            color: var(--muted);
            cursor: pointer;
        }

        /* ── Row ── */
        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 14px;
        }
        .row > div { min-width: 0; }

        /* ── Checkbox ── */
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            padding: 12px 16px;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            transition: all .2s;
            width: fit-content;
        }
        .checkbox-label:hover { border-color: var(--accent); background: var(--accent-light); }
        .checkbox-label input[type="checkbox"] {
            width: 16px; height: 16px;
            margin: 0;
            accent-color: var(--accent);
            cursor: pointer;
        }

        /* ── Variant Box ── */
        .variant-box {
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 14px;
            background: var(--bg);
            transition: box-shadow .2s;
        }
        .variant-box:hover {
            box-shadow: 0 4px 16px rgba(42,122,59,.08);
        }
        .variant-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }
        .variant-header strong {
            font-size: 13px;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: .03em;
        }

        /* ── Buttons ── */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-primary {
            background: var(--accent);
            color: var(--white);
            padding: 13px 32px;
            font-size: 15px;
            border-radius: 12px;
        }
        .btn-primary:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(42,122,59,.3);
        }
        .btn-secondary {
            background: var(--white);
            color: var(--accent);
            border: 1.5px solid var(--accent-mid);
        }
        .btn-secondary:hover {
            background: var(--accent-light);
            border-color: var(--accent);
        }
        .btn-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1.5px solid #fecaca;
            padding: 7px 14px;
            font-size: 12px;
        }
        .btn-danger:hover {
            background: #fecaca;
        }

        .form-footer {
            padding: 20px 32px 32px;
            display: flex;
            gap: 12px;
            border-top: 1px solid var(--border);
        }
    </style>
</head>

<body>

<form method="POST" action="{{ route('admin.post_insert_products') }}" enctype="multipart/form-data">
@csrf

<div class="container">

    <div class="form-header">
        <button type="button" class="back-btn" onclick="history.back()">&#8592;</button>
        <h2>➕ Thêm sản phẩm mới</h2>
    </div>

    <div class="form-body">

        <!-- Thông tin sản phẩm -->
        <div class="section">
            <div class="section-title">📋 Thông tin sản phẩm</div>
            <label>Tên sản phẩm</label>
            <input type="text" name="name" placeholder="Nhập tên sản phẩm..." required>
            <label>Mô tả</label>
            <textarea name="description" placeholder="Nhập mô tả sản phẩm..."></textarea>
        </div>

        <!-- Danh mục & Thương hiệu -->
        <div class="section">
            <div class="section-title">🏷️ Phân loại</div>
            <div class="row">
                <div>
                    <label>Danh mục sản phẩm</label>
                    <select name="category">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($category as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Thương hiệu</label>
                    <select name="brand">
                        <option value="">-- Chọn thương hiệu --</option>
                        @foreach($brand as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Ảnh chính -->
        <div class="section">
            <div class="section-title">🖼️ Ảnh sản phẩm</div>
            <label>Ảnh chính sản phẩm</label>
            <input type="file" name="main_image" accept="image/*">
        </div>

        <!-- Toggle biến thể -->
        <div class="section">
            <div class="section-title">⚙️ Cấu hình biến thể</div>
            <label class="checkbox-label">
                <input type="hidden" name="has_variant" value="0">
                <input type="checkbox" id="hasVariant" name="has_variant" value="1" onchange="toggleVariant()">
                Sản phẩm có biến thể
            </label>
        </div>

        <!-- Sản phẩm đơn -->
        <div class="section" id="simpleProduct">
            <div class="section-title">💰 Giá & Tồn kho</div>
            <div class="row">
                {{-- <div>
                    <label>Giá nhập</label>
                    <input type="number" name="cost_price" placeholder="0">
                </div> --}}
                <div>   
                    <label>Giá bán</label>
                    <input type="number" name="price" placeholder="0">
                </div>
                <div>
                    <label>Giá nhập</label>
                    <input type="number" name="costprice" placeholder="0">
                </div>
                <div>
                    <label>Tồn kho</label>
                    <input type="number" name="stock" placeholder="0">
                </div>
            </div>
            <div class="row">
                <div>
                    <label>Giảm giá (%)</label>
                    <input type="number" name="discount" placeholder="0">
                </div>
            </div>
            <input type="hidden" name="attributes" value="Nguyên bản">
        </div>

        <!-- Biến thể -->
        <div class="section" id="variantSection" style="display:none">
            <div class="section-title">🎨 Biến thể sản phẩm</div>
            <div id="variants"></div>
            <button type="button" class="btn btn-secondary" onclick="addVariant()">➕ Thêm biến thể</button>
        </div>

    </div>

    <div class="form-footer">
        <button type="submit" class="btn btn-primary">💾 Lưu sản phẩm</button>
    </div>

</div>
</form>

<!-- Template biến thể (ẩn) -->
<div id="variantTemplate" style="display:none">
    <div class="variant-box">
        <div class="variant-header">
            <strong>🎨 Biến thể</strong>
            <button type="button" class="btn btn-danger remove-variant">🗑 Xóa</button>
        </div>

        <label>Ảnh biến thể</label>
        <input type="file" name="variants[__INDEX__][image]" accept="image/*">

        <div class="row">
            <div>
                <label>Giá nhập</label>
                <input type="number" name="variants[__INDEX__][cost_price]" placeholder="0">
            </div>
            <div>
                <label>Giá bán</label>
                <input type="number" name="variants[__INDEX__][price]" placeholder="0">
            </div>
            <div>
                <label>Tồn kho</label>
                <input type="number" name="variants[__INDEX__][stock]" placeholder="0">
            </div>
        </div>
        <div class="row">
            <div>
                <label>Giảm giá (%)</label>
                <input type="number" name="variants[__INDEX__][discount]" placeholder="0">
            </div>
        </div>

        <div class="section-title" style="margin-top:8px;">🏷️ Thuộc tính</div>

        @php $i = 0; @endphp
        @foreach($attribute as $a)
            <label>{{ $a->name }}</label>
            <select name="variants[__INDEX__][attributes][{{ $i }}][]" multiple>
                @foreach($a->attributeValues as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                @endforeach
            </select>
            @php $i++; @endphp
        @endforeach
    </div>
</div>

<script>
let variantIndex = 0;

function toggleVariant() {
    const checked = document.getElementById('hasVariant').checked;
    document.getElementById('variantSection').style.display = checked ? 'block' : 'none';
    document.getElementById('simpleProduct').style.display = checked ? 'none' : 'block';
    if (checked && variantIndex === 0) addVariant();
}

function addVariant() {
    let template = document.getElementById('variantTemplate').innerHTML;
    template = template.replace(/__INDEX__/g, variantIndex);

    const div = document.createElement('div');
    div.innerHTML = template;

    div.querySelector('.remove-variant').onclick = function () {
        div.remove();
    };

    document.getElementById('variants').appendChild(div);
    variantIndex++;
}
</script>

</body>
</html>