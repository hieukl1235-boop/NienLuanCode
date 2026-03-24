<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Đánh giá sản phẩm</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: #f7f7f7;
      font-family: 'Inter', sans-serif;
      color: #1a1a1a;
      padding: 24px 16px 48px;
    }

    .wrap {
      max-width: 460px;
      margin: 0 auto;
    }

    a.back {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: 13px;
      color: #888;
      text-decoration: none;
      margin-bottom: 18px;
    }

    a.back:hover {
      color: #1a1a1a;
    }

    h1 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 18px;
    }

    /* Product */
    .product {
      background: #fff;
      border: 1px solid #ebebeb;
      border-radius: 12px;
      padding: 14px;
      display: flex;
      gap: 12px;
      margin-bottom: 14px;
      align-items: center;
    }

    .product img {
      width: 58px;
      height: 58px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid #f0f0f0;
    }

    .pname {
      font-size: 13.5px;
      font-weight: 500;
      margin-bottom: 3px;
    }

    .pvar {
      font-size: 12px;
      color: #aaa;
    }

    /* Card */
    .card {
      background: #fff;
      border: 1px solid #ebebeb;
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 12px;
    }

    label.block {
      display: block;
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 10px;
    }

    /* Star rating — CSS only, RTL trick */
    .star-group {
      display: flex;
      flex-direction: row-reverse;
      justify-content: flex-end;
      gap: 6px;
    }

    .star-group input[type=radio] {
      display: none;
    }

    .star-group label {
      font-size: 34px;
      color: #e0e0e0;
      cursor: pointer;
      transition: color .15s;
      font-weight: 400;
      line-height: 1;
    }

    /* Fill current and all previous stars */
    .star-group input:checked~label,
    .star-group label:hover,
    .star-group label:hover~label {
      color: #f59e0b;
    }

    /* Textarea */
    textarea {
      width: 100%;
      height: 100px;
      border: 1px solid #e8e8e8;
      border-radius: 8px;
      padding: 10px 12px;
      font-family: 'Inter', sans-serif;
      font-size: 13.5px;
      color: #1a1a1a;
      resize: none;
      outline: none;
      transition: border-color .2s;
      line-height: 1.55;
    }

    textarea::placeholder {
      color: #c0c0c0;
    }

    textarea:focus {
      border-color: #1a1a1a;
    }

    /* File upload */
    .file-label {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 8px 16px;
      border: 1.5px dashed #d8d8d8;
      border-radius: 8px;
      font-size: 13px;
      color: #888;
      cursor: pointer;
      transition: border-color .15s;
    }

    .file-label:hover {
      border-color: #aaa;
      color: #555;
    }

    input[type=file] {
      display: none;
    }

    /* Anonymous */
    .anon-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .anon-text .title {
      font-size: 13px;
      font-weight: 500;
    }

    .anon-text .sub {
      font-size: 12px;
      color: #aaa;
      margin-top: 2px;
    }

    /* CSS toggle via checkbox */
    .toggle-wrap {
      position: relative;
    }

    .toggle-wrap input {
      display: none;
    }

    .toggle-wrap input+span {
      display: block;
      width: 40px;
      height: 22px;
      background: #e0e0e0;
      border-radius: 100px;
      cursor: pointer;
      transition: background .2s;
      position: relative;
    }

    .toggle-wrap input+span::after {
      content: '';
      position: absolute;
      top: 3px;
      left: 3px;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #fff;
      transition: transform .2s;
    }

    .toggle-wrap input:checked+span {
      background: #1a1a1a;
    }

    .toggle-wrap input:checked+span::after {
      transform: translateX(18px);
    }

    /* Submit */
    button[type=submit] {
      width: 100%;
      padding: 13px;
      background: #1a1a1a;
      color: #fff;
      border: none;
      border-radius: 10px;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background .18s;
    }

    button[type=submit]:hover {
      background: #333;
    }
  </style>
</head>

<body>
  <div class="wrap">

    <a class="back" href="#">← Quay lại đơn hàng</a>
    <h1>Đánh giá sản phẩm</h1>

  
    <div class="product">
      @foreach($product->productImages as $img)
      <img src="{{ asset('storage/images/products/'. $img->image_url) }}" alt="" />
      @endforeach
      <div>
        <div class="pname">{{ $product->name }}</div>
        <div class="pvar">Màu Đen · Size 42</div>
      </div>
    </div>
   

    <!-- Product info -->
    

    <form action="{{ route('reviews.post', $id) }}" method="post">
      @csrf
      <!-- Stars -->
      <div class="card">
        <label class="block">Bạn đánh giá sao?</label>
        <div class="star-group">
          <input type="radio" name="rating" id="s5" value="5" />
          <label for="s5">★</label>
          <input type="radio" name="rating" id="s4" value="4" />
          <label for="s4">★</label>
          <input type="radio" name="rating" id="s3" value="3" />
          <label for="s3">★</label>
          <input type="radio" name="rating" id="s2" value="2" />
          <label for="s2">★</label>
          <input type="radio" name="rating" id="s1" value="1" />
          <label for="s1">★</label>
        </div>
      </div>

      <!-- Review text -->
      <div class="card">
        <label class="block" for="review">Nhận xét của bạn</label>
        <textarea id="review" name="review" placeholder="Chia sẻ trải nghiệm thực tế về sản phẩm..."></textarea>
      </div>

      <!-- Image upload -->
      {{-- <div class="card">
        <label class="block">Thêm ảnh <span style="font-weight:400;color:#aaa;font-size:12px">(tùy chọn)</span></label>
        <label class="file-label" for="imgs">
          📷 Chọn ảnh
        </label>
        <input type="file" id="imgs" name="images" accept="image/*" multiple />
      </div> --}}

      <!-- Anonymous -->
      {{-- <div class="card">
        <div class="anon-row">
          <div class="anon-text">
            <div class="title">Đánh giá ẩn danh</div>
            <div class="sub">Ẩn tên của bạn khỏi đánh giá</div>
          </div>
          <label class="toggle-wrap">
            <input type="checkbox" name="anonymous" />
            <span></span>
          </label>
        </div>
      </div> --}}

      <button type="submit">Gửi đánh giá</button>

    </form>
  </div>
</body>

</html>