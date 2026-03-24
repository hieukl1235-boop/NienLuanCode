<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm biến thể</title>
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

        .page-header { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .back-btn {
            width: 38px; height: 38px; border-radius: 10px;
            border: 1.5px solid var(--border); background: var(--white);
            color: var(--accent); font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all .2s;
            text-decoration: none;
        }
        .back-btn:hover { background: var(--accent); color: var(--white); border-color: var(--accent); }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; }

        /* Product info badge */
        .product-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent-light);
            border: 1px solid var(--accent-mid);
            border-radius: 10px;
            padding: 10px 16px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            color: var(--accent);
        }
        .product-badge img {
            width: 36px; height: 36px;
            border-radius: 7px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        /* Card */
        .card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(42,122,59,.07);
            max-width: 640px;
            overflow: hidden;
            margin-bottom: 20px;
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

        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label {
            font-size: 11px; font-weight: 700;
            letter-spacing: .07em; text-transform: uppercase; color: var(--muted);
        }
        .field input[type="text"],
        .field input[type="number"],
        .field select {
            padding: 10px 13px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            outline: none;
            background: var(--white);
            transition: border-color .2s;
        }
        .field input:focus, .field select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,122,59,.1);
        }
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
        .three-col { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }

        /* Form footer */
        .form-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            max-width: 640px;
        }
        .btn-cancel {
            padding: 10px 22px; border-radius: 10px;
            border: 1.5px solid var(--border); background: var(--white);
            color: var(--muted); font-family: 'DM Sans', sans-serif;
            font-size: 14px; font-weight: 600; cursor: pointer; transition: background .2s;
        }
        .btn-cancel:hover { background: var(--bg); }
        .btn-submit {
            padding: 10px 26px; border-radius: 10px;
            border: none; background: var(--accent); color: var(--white);
            font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: background .2s;
        }
        .btn-submit:hover { background: #1f5e2c; }
    </style>
</head>
<body>

    <div class="page-header">
        <a href="" class="back-btn">&#8592;</a>
        <h1>🎛️ Thêm biến thể</h1>
    </div>

    {{-- Tên sản phẩm đang thêm biến thể --}}
    <div class="product-badge">
        @foreach($product->productImages->take(1) as $img)
            <img src="{{ asset('storage/images/products/' . $img->image_url) }}">
        @endforeach
        📦 {{ $product->name }}
    </div>

    <form action="{{ route('admin.post_insert_variant',$id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Ảnh + SKU --}}
        <div class="card">
            <div class="card-head">📸 Thông tin cơ bản</div>
            <div class="card-body">
                <div class="field">
                    <label>Ảnh biến thể</label>
                    <input type="file" name="imgVar" accept="image/*">
                </div>
                {{-- <div class="field">
                    <label>SKU</label>
                    <input type="text" name="sku" placeholder="VD: TL027-XANH-L">
                </div> --}}
            </div>
        </div>

        {{-- Giá + Kho + Giảm --}}
        <div class="card">
            <div class="card-head">💰 Giá & Kho hàng</div>
            <div class="card-body">
                <div class="three-col">
                    <div class="field">
                        <label>Giá nhập</label>
                        <input type="number" name="cost_price" placeholder="0" min="0">
                    </div>
                    <div class="field">
                        <label>Giá bán</label>
                        <input type="number" name="price" placeholder="0" min="0">
                    </div>
                    <div class="field">
                        <label>Tồn kho</label>
                        <input type="number" name="quantity" placeholder="0" min="0">
                    </div>
                </div>
                <div class="two-col">
                    <div class="field">
                        <label>Giảm giá (%)</label>
                        <input type="number" name="discount" placeholder="0" min="0" max="100" value="0">
                    </div>
                    <div class="field">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="active">✅ Đang bán</option>
                            <option value="inactive">🚫 Ngừng bán</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Thuộc tính --}}
        <div class="card">
            <div class="card-head">🏷️ Thuộc tính</div>
            <div class="card-body">
                <div class="two-col">
                    @foreach($attribute as $a)
                        <div class="field">
                            <label>{{ $a->name }}</label>   
                            <select name="att[]">
                                <option value="0">-- Không chọn --</option>
                                @foreach($a->attributeValues as $v)
                                    <option value="{{ $v->id }}">{{ $v->value }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="button" class="btn-cancel" onclick="history.back()">Hủy</button>
            <button type="submit" class="btn-submit">💾 Lưu biến thể</button>
        </div>

    </form>

</body>
</html>