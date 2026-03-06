<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Đơn hàng của tôi</title>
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
      max-width: 560px;
      margin: 0 auto;
    }

    h1 {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 16px;
    }

    /* Tabs */
    .tabs {
      display: flex;
      gap: 6px;
      margin-bottom: 16px;
      overflow-x: auto;
      scrollbar-width: none;
    }

    .tabs::-webkit-scrollbar {
      display: none;
    }

    .tab {
      flex-shrink: 0;
      padding: 5px 14px;
      border-radius: 20px;
      font-size: 13px;
      border: 1px solid #e0e0e0;
      background: #fff;
      color: #888;
      cursor: pointer;
    }

    .tab.active {
      background: #1a1a1a;
      color: #fff;
      border-color: #1a1a1a;
    }

    /* Card */
    .card {
      background: #fff;
      border-radius: 12px;
      border: 1px solid #ebebeb;
      margin-bottom: 12px;
      overflow: hidden;
    }

    .card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 14px;
      border-bottom: 1px solid #f0f0f0;
    }

    .shop {
      font-size: 13px;
      font-weight: 600;
    }

    .order-no {
      font-size: 11px;
      color: #aaa;
      margin-top: 2px;
    }

    .badge {
      font-size: 11.5px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 20px;
    }

    .b-done {
      background: #f0fdf4;
      color: #16a34a;
    }

    .b-ship {
      background: #fffbeb;
      color: #d97706;
    }

    .b-process {
      background: #eff6ff;
      color: #2563eb;
    }

    .b-cancel {
      background: #fef2f2;
      color: #dc2626;
    }

    /* Product row */
    .item {
      display: flex;
      gap: 12px;
      padding: 12px 14px;
      border-bottom: 1px solid #f5f5f5;
    }

    .item:last-of-type {
      border-bottom: none;
    }

    .item img {
      width: 64px;
      height: 64px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid #f0f0f0;
      flex-shrink: 0;
    }

    .item-info {
      flex: 1;
      min-width: 0;
    }

    .item-name {
      font-size: 13.5px;
      font-weight: 500;
      margin-bottom: 3px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .item-var {
      font-size: 12px;
      color: #aaa;
      margin-bottom: 6px;
    }

    .item-bot {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .qty {
      font-size: 12px;
      color: #999;
    }

    .price {
      font-size: 14px;
      font-weight: 600;
    }

    .price .old {
      font-size: 11px;
      font-weight: 400;
      color: #bbb;
      text-decoration: line-through;
      margin-right: 4px;
    }

    /* Footer */
    .card-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 14px;
      background: #fafafa;
      border-top: 1px solid #f0f0f0;
      flex-wrap: wrap;
      gap: 8px;
    }

    .total {
      font-size: 14px;
      font-weight: 600;
    }

    .total span {
      font-size: 11px;
      color: #aaa;
      font-weight: 400;
      display: block;
      margin-bottom: 1px;
    }

    .btns {
      display: flex;
      gap: 7px;
    }

    .btn {
      padding: 7px 14px;
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 500;
      cursor: pointer;
      border: 1px solid #e0e0e0;
      background: #fff;
      color: #555;
      transition: background .15s;
    }

    .btn:hover {
      background: #f5f5f5;
    }

    .btn.dark {
      background: #1a1a1a;
      color: #fff;
      border-color: #1a1a1a;
    }

    .btn.dark:hover {
      background: #333;
    }
  </style>
</head>

<body>
  <div class="wrap">
    <h1>Đơn hàng của tôi</h1>

    <div class="tabs">
      <div class="tab active">Tất cả</div>
      <div class="tab">Đang xử lý</div>
      <div class="tab">Đang giao</div>
      <div class="tab">Đã nhận</div>
      <div class="tab">Đã huỷ</div>
    </div>

    <!-- Đã giao -->
    @foreach ($orders as $o)
      @foreach ($o->orderItems as $oi)
        <div class="card">
          <div class="card-head">
            <div>
              <div class="shop">ID đơn hàng: #{{ $o->id }}</div>
              <div class="order-no">{{$oi->created_at}}</div>
            </div>
            <div class="badge b-ship">{{ $o->status }}</div>
          </div>

          <div class="item">
            @foreach ($oi->variant->product->productImages as $pi)
              <img src="{{ asset('storage/images/products/' . $pi->image_url) }}" alt="" />
            @endforeach
            <div class="item-info">
              <div class="item-name">{{ $oi->variant->product->name }}</div>
              <div class="item-var">
                @foreach ($oi->variant->variantAttributes as $va)
                  {{ $va->attributeValue->value }} ·

                @endforeach
              </div>
              <div class="item-bot">
                <div class="qty">{{ $oi->quantity }}</div>
                @if($oi->variant->discount->discount_percent !=0)
                @php
                $discounted_price = $oi->variant->price->price - ($oi->variant->price->price * $oi->variant->discount->discount_percent / 100);
                @endphp
                
                <div class="price"><span class="old">{{ number_format($discounted_price ) }}₫</span>{{number_format($oi->variant->price->price)}}₫</div>
                @endif
              </div>
            </div>
          </div>

          

          <div class="card-foot">
            <div class="total"><span>Tổng thanh toán</span>{{ number_format($o->total_price) }}₫</div>
            <div class="btns">
              <button class="btn">⭐ Đánh giá</button>
              <button class="btn">🔄 Mua lại</button>
            </div>
          </div>
        </div>
      @endforeach
    @endforeach
    {{-- <!-- Đang giao -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="shop">Tech Gadgets VN</div>
          <div class="order-no">#ORD-20240902 · 04/03/2026</div>
        </div>
        <div class="badge b-ship">Đang giao hàng</div>
      </div>

      <div class="item">
        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=200&q=80" alt="" />
        <div class="item-info">
          <div class="item-name">Đồng Hồ SmartWatch X5</div>
          <div class="item-var">Màu Đen · Dây Silicon</div>
          <div class="item-bot">
            <div class="qty">x1 chiếc</div>
            <div class="price">1.890.000₫</div>
          </div>
        </div>
      </div>

      <div class="item">
        <img src="https://images.unsplash.com/photo-1585298723682-7115561c51b7?w=200&q=80" alt="" />
        <div class="item-info">
          <div class="item-name">Tai Nghe Bluetooth TWS Pro</div>
          <div class="item-var">Màu Trắng</div>
          <div class="item-bot">
            <div class="qty">x1 chiếc</div>
            <div class="price"><span class="old">550.000₫</span>450.000₫</div>
          </div>
        </div>
      </div>

      <div class="card-foot">
        <div class="total"><span>Tổng thanh toán</span>2.340.000₫</div>
        <div class="btns">
          <button class="btn">Liên hệ</button>
          <button class="btn dark">Theo dõi</button>
        </div>
      </div>
    </div>

    <!-- Đang xử lý -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="shop">Organic Beauty</div>
          <div class="order-no">#ORD-20240915 · 05/03/2026</div>
        </div>
        <div class="badge b-process">Đang xử lý</div>
      </div>

      <div class="item">
        <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=200&q=80" alt="" />
        <div class="item-info">
          <div class="item-name">Bộ Dưỡng Da Organic 5 Bước</div>
          <div class="item-var">Da hỗn hợp · Full size</div>
          <div class="item-bot">
            <div class="qty">x1 bộ</div>
            <div class="price"><span class="old">980.000₫</span>750.000₫</div>
          </div>
        </div>
      </div>

      <div class="card-foot">
        <div class="total"><span>Tổng thanh toán</span>750.000₫</div>
        <div class="btns">
          <button class="btn">Huỷ đơn</button>
        </div>
      </div>
    </div>

    <!-- Đã huỷ -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="shop">Sách Hay Books</div>
          <div class="order-no">#ORD-20240820 · 20/02/2026</div>
        </div>
        <div class="badge b-cancel">Đã huỷ</div>
      </div>

      <div class="item" style="opacity:.45">
        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=200&q=80" alt="" />
        <div class="item-info">
          <div class="item-name">Combo Sách Kỹ Năng Lãnh Đạo</div>
          <div class="item-var">Bìa mềm · 3 cuốn</div>
          <div class="item-bot">
            <div class="qty">x1 combo</div>
            <div class="price">320.000₫</div>
          </div>
        </div>
      </div>

      <div class="card-foot">
        <div class="total"><span style="color:#16a34a">Đã hoàn tiền</span>320.000₫</div>
        <div class="btns">
          <button class="btn">🔄 Mua lại</button>
        </div>
      </div>
    </div> --}}

  </div>
</body>

</html>