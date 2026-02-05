<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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

        form {
            max-width: 900px;
            margin: 0 auto 30px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        label {
            display: block;
            margin: 15px 0 5px 0;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        input[type="text"],
        textarea,
        select,
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            margin: 5px 0 10px 0;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        textarea:focus,
        select:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        select {
            cursor: pointer;
            background: white;
        }

        input[type="file"] {
            padding: 10px;
            border: 2px dashed #667eea;
            background: #f8f9ff;
            cursor: pointer;
        }

        input[type="file"]:hover {
            background: #eef1ff;
            border-color: #5568d3;
        }

        img {
            margin: 15px 10px 15px 0;
            transition: transform 0.3s ease;
        }

        img:hover {
            transform: scale(1.05);
        }

        .product-image {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin: 20px 10px 0 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        button:active {
            transform: translateY(0);
        }

        button[style*="color:red"] {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
        }

        button[style*="color:red"]:hover {
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.6);
        }

        div {
            margin: 25px 0 15px 0;
            font-weight: 700;
            color: #333;
            font-size: 16px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        span {
            display: inline-block;
            margin: 5px 0;
            color: #555;
            font-size: 14px;
            font-weight: 500;
        }

        div[style*="color:red"] {
            background: #ffebee;
            color: #c62828 !important;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #c62828;
            border-bottom: none;
            margin: 20px auto;
            max-width: 900px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            form {
                padding: 20px;
            }

            img {
                width: 100px !important;
            }
        }
    </style>
</head>

<body>
    <form action="{{ route('admin.postUdProduct', $product->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method ('PUT')
        <input type="text" name="name" value="{{ $product->name }}">
        @foreach($product->productImages as $img)
            <img src="{{asset('storage/images/products/' . $img->image_url)}}"
                style="width:120px; height:auto; border:1px solid #ccc; border-radius:6px" alt="Product"
                class="product-image">

        @endforeach
        <input type="file" name="img_main">
        <textarea name="description">{{ $product->description }}</textarea>
        <select name="brand">
            @foreach($brand as $b)
                <option value="{{ $b->id }}" {{ $b->id == $product->brand_id ? 'selected' : '' }}>
                    {{ $b->name }}
                </option>
            @endforeach
        </select>
        <select name="category">
            @foreach($category as $c)
                <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>

        @php
            $i = 1;
        @endphp

        @foreach($product->productVariants as $p)
            <div>Biến thể thứ {{ $i }}</div>
            @foreach($p->variantImages as $img)
                <img style="width:120px; height:auto; border:1px solid #ccc; border-radius:6px"
                    src="{{ asset('storage/images/variants/' . $img->image_url) }}">
                <input type="file" name="variants[{{ $p->id }}][imgVar]">

            @endforeach
            <div>SKU: {{ $p->sku }}</div>
            <label>Giá nhập</label>
            <input type="number" name="variants[{{ $p->id }}][cost_price]" value="{{ $p->price->cost_price }}">
            <label>Giá bán</label>

            <input type="number" name="variants[{{ $p->id }}][price]" value="{{ $p->price->price }}">
            <label>Số lượng tồn kho</label>

            <input type="number" name="variants[{{ $p->id }}][quantity]" value="{{ $p->inventory->quantity }}">
            
            <label>Giảm giá</label>


            <input type="number" name="variants[{{ $p->id }}][discount]" value="{{ $p->discount->discount_percent ?? 0 }}">
            <span>Thuộc tính:</span>
            @php
            $temp = [];
            @endphp
            @foreach($p->variantAttributes as $a)
                <span> {{ $a->attributeValue->value }}, </span>
                 @php
                    
                    $temp[] = $a->attributeValue->value;
                @endphp
            @endforeach
            @foreach($attribute as $a)
            <div>{{ $a->name }}</div>
            <select name="variants[{{ $p->id }}][att][]">
                @foreach ($a->attributeValues as $v)
                <option value="{{ $v->id }}" {{ in_array($v->value,$temp) ? 'selected' : ''  }}>{{ $v->value }}</option>
                @endforeach
                    <option value="0">-- Không chọn --</option>
            </select>

            @endforeach
            {{-- <div>Giá bán ra:{{ $p->price->price - $p->price->price * $p->discount->discount_percent / 100 }} </div>
            --}}

            @php
                $i++;
            @endphp
        @endforeach
        <button>Cập nhật</button>
    </form>
    @foreach($product->productVariants as $p)
        <form action="{{ route('admin.test', $p->id) }}" method="POST" onsubmit="return confirm('Xóa biến thể này?')"
            style="display:inline">
            @csrf
             @method('DELETE') 
            <button style="color:red">Xóa biến thể {{ $p->sku }}</button>
        </form>
    @endforeach
    @if(session('error'))
        <div style="color:red">
            {{ session('error') }}
        </div>
    @endif


</body>

</html>