<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Top khách hàng</title>
  <style>
    body {
      font-family: sans-serif;
      padding: 24px;
      background: #f5f5f5;
      color: #111;
    }

    .header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 16px;
    }

    .btn-back {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 7px 14px;
      font-size: 13px;
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 8px;
      cursor: pointer;
      color: #444;
      text-decoration: none;
    }

    .btn-back:hover {
      background: #f0f0f0;
    }

    .btn-back .arrow {
      font-size: 16px;
      line-height: 1;
    }

    h2 {
      font-size: 16px;
      font-weight: 500;
      margin: 0;
    }

    p.subtitle {
      font-size: 13px;
      color: #888;
      margin-bottom: 12px;
    }

    .list {
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      overflow: hidden;
    }

    .row {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 16px;
      border-bottom: 1px solid #f0f0f0;
    }

    .row:last-child {
      border-bottom: none;
    }

    .rank {
      width: 24px;
      font-size: 13px;
      font-weight: 500;
      color: #888;
    }

    .rank.gold {
      color: #BA7517;
    }

    .rank.silver {
      color: #888780;
    }

    .rank.bronze {
      color: #D85A30;
    }

    .avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 500;
      flex-shrink: 0;
    }

    .info {
      flex: 1;
    }

    .info .name {
      font-size: 14px;
      font-weight: 500;
    }

    .info .orders {
      font-size: 12px;
      color: #888;
    }

    .amount {
      font-size: 14px;
      font-weight: 500;
      white-space: nowrap;
    }

    .footer {
      display: flex;
      justify-content: space-between;
      font-size: 12px;
      color: #888;
      margin-top: 8px;
      padding: 0 4px;
    }
  </style>
</head>

<body>

  <div class="header">
    <a class="btn-back" href="#" onclick="history.back(); return false;">
      <span class="arrow">&#8592;</span> Quay lại
    </a>
    <h2>Top khách hàng</h2>
  </div>

  <p class="subtitle">Xếp hạng theo doanh thu</p>

  <div class="list">
    @php
    $i=1;
    @endphp
    @foreach($potentialCustomers as $c)
      <div class="row">
        <div class="rank gold">{{ $i }}</div>
        <div class="avatar" style="background:#FAEEDA;color:#854F0B;">{{ $i }}</div>
        <div class="info">
          <div class="name">{{ $c->name }}</div>
          <div class="orders">{{ $c->orders_count }} đơn hàng</div>
        </div>
        <div class="amount">{{ number_format($c->orders_sum_total_price) }} đ</div>
      </div>
      @php
      $i++;
      @endphp
    @endforeach
    

  </div>

</body>

</html>