<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        }

        .section {
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row > div {
            flex: 1;
        }

        .variant-box {
            border: 1px dashed #aaa;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #fafafa;
        }

        .variant-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-primary {
            background: #6c63ff;
            color: #fff;
        }

        .btn-secondary {
            background: #ddd;
        }

        .btn-danger {
            background: #ff5b5b;
            color: #fff;
        }
    </style>
</head>

<body>

<form method="POST" action="{{ route('admin.post_insert_products') }}" enctype="multipart/form-data">
@csrf

<div class="container">
    <h2>➕ Thêm sản phẩm mới</h2>

    <!-- THÔNG TIN SẢN PHẨM -->
    <div class="section">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" required>

        <label>Mô tả</label>
        <textarea name="description" rows="3"></textarea>
    </div>

    <!-- DANH MỤC -->
    <div class="section">
        <label>Danh mục sản phẩm</label>
        <div class="row">
            <div>
                <select name="category">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach($category as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- THƯƠNG HIỆU -->
    <div class="section">
        <label>Thương hiệu</label>
        <div class="row">
            <div>
                <select name="brand">
                    <option value="">-- Chọn thương hiệu --</option>
                    @foreach($brand as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>

                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="section">
        <label>Ảnh chính sản phẩm</label>
        <input type="file" name="main_image" accept="image/*">
    </div>

    <!-- BIẾN THỂ -->
    <div class="section">
        <label>
            <input type="hidden" name="has_variant" value="0">
            <input type="checkbox" id="hasVariant" name="has_variant" value="1" onchange="toggleVariant()">
            Sản phẩm có biến thể
        </label>
    </div>

    <!-- SẢN PHẨM ĐƠN -->
    <div class="section" id="simpleProduct">
        <h3>Giá & Tồn kho</h3>
        <div class="row">
            <div>
                <label>Giá nhập</label>
                <input type="number" name="cost_price">
            </div>
            <div>
                <label>Giá bán</label>
                <input type="number" name="price">
            </div>
            <div>
                <label>Giá nhập</label>
                <input type="number" name="costprice">
            </div>
            <div>
                <label>Tồn kho</label>
                <input type="number" name="stock" >
            </div>
        </div>
        <div class="row">
            <div>
                <label>Giảm giá</label>
                <input type="number" name="discount">
            </div>
        </div>

        <input type="hidden" name="attributes" value="Nguyên bản">
    </div>

    <!-- BIẾN THỂ -->
    <div class="section" id="variantSection" style="display:none">
        <h3>🎨 Biến thể</h3>
        <div id="variants"></div>
        <button type="button" class="btn btn-secondary" onclick="addVariant()">➕ Thêm biến thể</button>
    </div>

    <button class="btn btn-primary">Lưu sản phẩm</button>
</div>

</form>

<!-- TEMPLATE BIẾN THỂ (ẨN) -->
<div id="variantTemplate" style="display:none">
    <div class="variant-box">
        <div class="variant-header">
            <strong>Biến thể</strong>
            <button type="button" class="btn btn-danger remove-variant">Xóa</button>
        </div>

        <label>Ảnh biến thể</label>
        <input type="file" name="variants[__INDEX__][image]">

        <div class="row">
            <div>
                <label>Giá nhập</label>
                <input type="number" name="variants[__INDEX__][cost_price]">
            </div>
            <div>
                <label>Giá bán</label>
                <input type="number" name="variants[__INDEX__][price]">
            </div>
            <div>
                <label>Tồn kho</label>
                <input type="number" name="variants[__INDEX__][stock]">
            </div>

        </div>
          <div class="row">
            <div>
                <label>Giảm giá</label>
                <input type="number" name="variants[__INDEX__][discount]">
            </div>
           
        </div>

        <h4>Thuộc tính</h4>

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
