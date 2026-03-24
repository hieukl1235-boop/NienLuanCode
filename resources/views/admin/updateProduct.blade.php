<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa sản phẩm</title>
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
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); padding: 28px 24px 80px; }

        /* Header */
        .page-header { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .back-btn {
            width: 38px; height: 38px; border-radius: 10px;
            border: 1.5px solid var(--border); background: var(--white);
            color: var(--accent); font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all .2s;
        }
        .back-btn:hover { background: var(--accent); color: var(--white); border-color: var(--accent); }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; }

        /* Card */
        .card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(42,122,59,.07);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .card-head {
            background: var(--accent-light);
            padding: 14px 22px;
            border-bottom: 1px solid var(--border);
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
        }
        .card-body { padding: 22px; display: flex; flex-direction: column; gap: 16px; }

        /* Fields */
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label {
            font-size: 11px; font-weight: 700;
            letter-spacing: .07em; text-transform: uppercase; color: var(--muted);
        }
        .field input[type="text"],
        .field input[type="number"],
        .field textarea,
        .field select {
            padding: 10px 13px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            outline: none;
            transition: border-color .2s;
            background: var(--white);
        }
        .field input:focus, .field textarea:focus, .field select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,122,59,.1);
        }
        .field textarea { min-height: 100px; resize: vertical; line-height: 1.6; }
        .field input[type="file"] {
            padding: 9px 12px;
            border-radius: 9px;
            border: 1.5px dashed var(--accent-mid);
            background: var(--accent-light);
            font-size: 13px;
            color: var(--muted);
            cursor: pointer;
        }
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* Image preview */
        .img-preview { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 6px; }
        .img-preview img {
            width: 90px; height: 90px;
            object-fit: cover;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            transition: transform .2s;
        }
        .img-preview img:hover { transform: scale(1.05); }

        /* Variant card */
        .variant-card {
            background: var(--bg);
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .variant-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .variant-title {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--accent);
        }
        .sku-badge {
            font-size: 12px;
            font-weight: 600;
            background: var(--accent-light);
            color: var(--accent);
            padding: 3px 10px;
            border-radius: 20px;
            font-family: monospace;
        }
        .attr-badges { display: flex; flex-wrap: wrap; gap: 6px; }
        .attr-badge {
            font-size: 12px;
            background: var(--accent-mid);
            color: var(--accent);
            padding: 2px 10px;
            border-radius: 6px;
            font-weight: 600;
        }
        .variant-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; }

        /* Status toggle */
        .status-field { display: flex; flex-direction: column; gap: 6px; }
        .status-field label { font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: var(--muted); }
        .status-select {
            padding: 10px 13px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            outline: none;
            background: var(--white);
            cursor: pointer;
            transition: border-color .2s;
        }
        .status-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(42,122,59,.1); }
        .status-select option[value="1"] { color: var(--accent); }
        .status-select option[value="0"] { color: #b91c1c; }

        /* Variant delete area */
        .variant-footer { display: flex; justify-content: flex-end; padding-top: 8px; border-top: 1px solid var(--border); }
        .btn-delete-variant {
            padding: 7px 14px; border-radius: 8px;
            border: 1.5px solid #fecaca; background: #fef2f2; color: #b91c1c;
            font-family: 'DM Sans', sans-serif; font-size: 12.5px; font-weight: 600;
            cursor: pointer; transition: background .15s;
        }
        .btn-delete-variant:hover { background: #fecaca; }

        /* Buttons */
        .form-footer { display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; }
        .btn-submit {
            padding: 11px 26px; border-radius: 10px;
            border: none; background: var(--accent); color: var(--white);
            font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: background .2s;
        }
        .btn-submit:hover { background: #1f5e2c; }

        /* Error */
        .alert-error {
            background: #fef2f2; border-left: 4px solid #f87171;
            border-radius: 10px; padding: 14px 18px;
            color: #b91c1c; font-size: 13.5px; font-weight: 500;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>✏️ Chỉnh sửa sản phẩm</h1>
    </div>

    @if(session('error'))
        <div class="alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.postUdProduct', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Thông tin chung --}}
        <div class="card">
            <div class="card-head">📦 Thông tin sản phẩm</div>
            <div class="card-body">
                <div class="field">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" value="{{ $product->name }}">
                </div>
                <div class="field">
                    <label>Mô tả</label>
                    <textarea name="description">{{ $product->description }}</textarea>
                </div>
                <div class="two-col">
                    <div class="field">
                        <label>Thương hiệu</label>
                        <select name="brand">
                            @foreach($brand as $b)
                                <option value="{{ $b->id }}" {{ $b->id == $product->brand_id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>Danh mục</label>
                        <select name="category">
                            @foreach($category as $c)
                                <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label>Ảnh sản phẩm hiện tại</label>
                    <div class="img-preview">
                        @foreach($product->productImages as $img)
                            <img src="{{ asset('storage/images/products/' . $img->image_url) }}" alt="Product">
                        @endforeach
                    </div>
                    <input type="file" name="img_main">
                </div>
            </div>
        </div>

        {{-- Biến thể --}}
        <div class="card">
            <div class="card-head">🎛️ Biến thể sản phẩm</div>
            <div class="card-body">

                @php $i = 1; @endphp

                @foreach($product->productVariants as $p)
                    <div class="variant-card">

                        <div class="variant-head">
                            <span class="variant-title">Biến thể {{ $i }}</span>
                            <span class="sku-badge">{{ $p->sku }}</span>
                        </div>

                        {{-- Thuộc tính hiện tại --}}
                        @php $temp = []; @endphp
                        <div class="attr-badges">
                            @foreach($p->variantAttributes as $a)
                                <span class="attr-badge">{{ $a->attributeValue->value }}</span>
                                @php $temp[] = $a->attributeValue->value; @endphp
                            @endforeach
                        </div>

                        {{-- Ảnh biến thể --}}
                        <div class="field">
                            <label>Ảnh biến thể</label>
                            <div class="img-preview">
                                @foreach($p->variantImages as $img)
                                    <img src="{{ asset('storage/images/variants/' . $img->image_url) }}">
                                @endforeach
                            </div>
                            <input type="file" name="variants[{{ $p->id }}][imgVar]">
                        </div>

                        {{-- Giá + Kho + Giảm giá + Trạng thái --}}
                        <div class="variant-grid">
                            <div class="field">
                                <label>Giá nhập</label>
                                <input type="number" name="variants[{{ $p->id }}][cost_price]" value="{{ $p->price->cost_price }}">
                            </div>
                            <div class="field">
                                <label>Giá bán</label>
                                <input type="number" name="variants[{{ $p->id }}][price]" value="{{ $p->price->price }}">
                            </div>
                            <div class="field">
                                <label>Tồn kho</label>
                                <input type="number" name="variants[{{ $p->id }}][quantity]" value="{{ $p->inventory->quantity }}">
                            </div>
                            <div class="field">
                                <label>Giảm giá (%)</label>
                                <input type="number" name="variants[{{ $p->id }}][discount]" value="{{ $p->discount->discount_percent ?? 0 }}">
                            </div>
                            <div class="status-field">
                                <label>Trạng thái</label>
                                <select name="variants[{{ $p->id }}][status]" class="status-select">
                                    <option value="active" {{ ($p->status ?? 1) == 'active' ? 'selected' : '' }}>✅ Đang bán</option>
                                    <option value="inactive" {{ ($p->status ?? 1) == 'inactive' ? 'selected' : '' }}>🚫 Ngừng bán</option>
                                </select>
                            </div>
                        </div>

                        {{-- Thuộc tính chỉnh sửa --}}
                        <div class="two-col">
                            @foreach($attribute as $a)
                                <div class="field">
                                    <label>{{ $a->name }}</label>
                                    <select name="variants[{{ $p->id }}][att][]">
                                        @foreach($a->attributeValues as $v)
                                            <option value="{{ $v->id }}" {{ in_array($v->value, $temp) ? 'selected' : '' }}>{{ $v->value }}</option>
                                        @endforeach
                                        <option value="0">-- Không chọn --</option>
                                    </select>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    @php $i++; @endphp
                @endforeach

            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">💾 Cập nhật sản phẩm</button>
        </div>
    </form>

    {{-- Xóa biến thể (form riêng) --}}
    @foreach($product->productVariants as $p)
        <form action="{{ route('admin.test', $p->id) }}" method="POST"
            onsubmit="return confirm('Xóa biến thể {{ $p->sku }}?')"
            style="display:inline; margin-right:8px; margin-top:12px">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete-variant">🗑 Xóa biến thể {{ $p->sku }}</button>
        </form>
    @endforeach

</body>
</html>