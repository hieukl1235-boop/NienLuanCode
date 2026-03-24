<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Đơn hàng của tôi</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:           #EBF8FF;
      --white:        #FFFFFF;
      --dark:         #0A2540;
      --accent:       #0081C8;
      --accent-light: #D6F1FC;
      --accent-mid:   #B8DFF2;
      --muted:        #4A7A9B;
      --border:       #B8DFF2;
      --gold:         #FFD84D;
    }

    body {
      background: var(--bg);
      font-family: 'DM Sans', sans-serif;
      color: var(--dark);
      min-height: 100vh;
      padding: 32px 16px 64px;
    }

    .wrap {
      max-width: 600px;
      margin: 0 auto;
    }

    .btn-back {
      width: 38px; height: 38px;
      border-radius: 10px;
      border: 1.5px solid var(--border);
      background: var(--white);
      color: var(--accent);
      font-size: 18px;
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      transition: all .2s;
    }
    .btn-back:hover {
      background: var(--accent);
      color: var(--white);
      border-color: var(--accent);
    }

    /* ── Header ── */
    .page-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 28px;
    }
    .page-header .icon {
      width: 42px; height: 42px;
      background: var(--accent);
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }
    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 24px;
      font-weight: 700;
      color: var(--dark);
    }

    /* ── Tabs ── */
    .tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 24px;
      overflow-x: auto;
      scrollbar-width: none;
      padding-bottom: 2px;
    }
    .tabs::-webkit-scrollbar { display: none; }
    .tab {
      flex-shrink: 0;
      padding: 6px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 500;
      border: 1.5px solid var(--border);
      background: var(--white);
      color: var(--muted);
      cursor: pointer;
      transition: all .2s;
    }
    .tab:hover { border-color: var(--accent); color: var(--accent); }
    .tab.active {
      background: var(--accent);
      color: var(--white);
      border-color: var(--accent);
    }

    /* ── Card ── */
    .card {
      background: var(--white);
      border-radius: 16px;
      border: 1px solid var(--border);
      margin-bottom: 16px;
      overflow: hidden;
      transition: box-shadow .25s, transform .25s;
    }
    .card:hover {
      box-shadow: 0 8px 32px rgba(0, 129, 200, .12);
      transform: translateY(-2px);
      border-color: var(--accent);
    }

    /* ── Card Head ── */
    .card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 18px;
      border-bottom: 1px solid var(--border);
      background: var(--accent-light);
    }
    .shop {
      font-size: 13.5px;
      font-weight: 600;
      color: var(--dark);
    }
    .order-no {
      font-size: 11.5px;
      color: var(--muted);
      margin-top: 2px;
    }

    /* ── Status Badges ── */
    .badge {
      font-size: 11.5px;
      font-weight: 700;
      padding: 5px 12px;
      border-radius: 20px;
      letter-spacing: .03em;
      white-space: nowrap;
    }
    .b-done    { background: #EAFAF1; color: #15803D; }
    .b-ship    { background: #FFFBEB; color: #B45309; }
    .b-process { background: var(--accent-light); color: var(--accent); }
    .b-cancel  { background: #FEF2F2; color: #B91C1C; }

    /* ── Item ── */
    .item {
      display: flex;
      gap: 14px;
      padding: 14px 18px;
      border-bottom: 1px solid var(--bg);
      align-items: flex-start;
    }
    .item:last-of-type { border-bottom: none; }

    .item img {
      width: 72px; height: 72px;
      border-radius: 10px;
      object-fit: cover;
      border: 1px solid var(--border);
      flex-shrink: 0;
      background: var(--bg);
    }

    .item-info { flex: 1; min-width: 0; }

    .item-name {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      color: var(--dark);
    }
    .item-var {
      font-size: 12px;
      color: var(--muted);
      margin-bottom: 10px;
      background: var(--accent-light);
      display: inline-block;
      padding: 2px 10px;
      border-radius: 20px;
    }
    .item-bot {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .qty {
      font-size: 12px;
      color: var(--muted);
      background: var(--bg);
      padding: 3px 10px;
      border-radius: 6px;
      border: 1px solid var(--border);
    }
    .price {
      font-size: 15px;
      font-weight: 700;
      color: var(--accent);
    }
    .price .old {
      font-size: 11.5px;
      font-weight: 400;
      color: #bbb;
      text-decoration: line-through;
      margin-right: 5px;
    }

    /* ── Card Foot ── */
    .card-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 18px;
      background: var(--bg);
      border-top: 1px solid var(--border);
      flex-wrap: wrap;
      gap: 10px;
    }
    .total {
      font-size: 15px;
      font-weight: 700;
      color: var(--dark);
    }
    .total span {
      font-size: 11px;
      color: var(--muted);
      font-weight: 400;
      display: block;
      margin-bottom: 2px;
      letter-spacing: .04em;
      text-transform: uppercase;
    }

    /* ── Buttons ── */
    .btns { display: flex; gap: 8px; flex-wrap: wrap; }

    .btn {
      padding: 8px 18px;
      border-radius: 9px;
      font-size: 13px;
      font-weight: 600;
      font-family: 'DM Sans', sans-serif;
      cursor: pointer;
      border: 1.5px solid var(--border);
      background: var(--white);
      color: var(--muted);
      transition: all .2s;
    }
    .btn:hover {
      border-color: var(--accent);
      color: var(--accent);
      background: var(--accent-light);
    }
    .btn.dark {
      background: var(--accent);
      color: var(--white);
      border-color: var(--accent);
    }
    .btn.dark:hover {
      background: #005FA3;
      border-color: #005FA3;
    }
  </style>
</head>

<body>
  <div class="wrap">

    <div class="page-header">
      <button class="btn-back" onclick="history.back()">&#8592;</button>
      <div class="icon">🛍</div>
      <h1>Đơn hàng của tôi</h1>
    </div>

    @foreach ($orders as $o)
      @foreach ($o->orderItems as $oi)
        <div class="card">
          <div class="card-head">
            <div>
              <div class="shop">Đơn hàng #{{ $o->id }}</div>
              <div class="order-no">{{ $oi->created_at }}</div>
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
                <div class="qty">x{{ $oi->quantity }}</div>
                @if($oi->variant->discount->discount_percent ?? 0 != 0)
                  @php
                    $discounted_price = $oi->variant->price->cost_price - ($oi->variant->price->cost_price * $oi->variant->discount->discount_percent / 100);
                  @endphp
                  <div class="price">
                    <span class="old">{{ number_format($oi->variant->price->cost_price) }}₫</span>
                    {{ number_format($discounted_price) }}₫
                  </div>
                @endif
              </div>
            </div>
          </div>

          <div class="card-foot">
            <div class="total">
              <span>Tổng thanh toán</span>
              {{ number_format($o->total_price) }}₫
            </div>
            <div class="btns">
              @if($o->status == 'Đã giao hàng')
                <form method="get" action="{{ route('reviews', $oi->variant->product->id) }}">
                  <button class="btn">⭐ Đánh giá</button>
                </form>
              @elseif($o->status == 'Chờ xác nhận')
                <form method="post" action="{{ route('order.cancel', $o->id) }}">
                  @csrf
                  <button class="btn dark">Hủy đơn</button>
                </form>
              @elseif($o->status == 'Đang giao')
                <button class="btn">📞 Liên hệ</button>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    @endforeach

  </div>
</body>
</html>