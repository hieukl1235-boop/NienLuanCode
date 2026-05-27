<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #F2F8F3;
            --white: #FFFFFF;
            --dark: #162418;
            --accent: #2A7A3B;
            --accent-light: #E4F4E7;
            --accent-mid: #C2E3C8;
            --muted: #5C7A62;
            --border: #D0E8D5;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            padding: 28px 24px 60px;
        }

        /* Header */
        .page-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
        }

        .back-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--accent);
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
            text-decoration: none;
        }

        .back-btn:hover {
            background: var(--accent);
            color: var(--white);
            border-color: var(--accent);
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
        }

        /* Stat Cards */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .stat-icon {
            font-size: 26px;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-change {
            font-size: 12px;
            font-weight: 600;
        }

        .up {
            color: var(--accent);
        }

        .down {
            color: #b91c1c;
        }

        /* Section title */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--dark);
        }

        /* Card */
        .card {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid var(--border);
            padding: 22px;
            box-shadow: 0 4px 20px rgba(42, 122, 59, .06);
        }

        /* Two column layout */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 700px) {
            .two-col {
                grid-template-columns: 1fr;
            }
        }

        /* Bar chart */
        .bar-chart {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .bar-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .bar-label-row {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
        }

        .bar-label {
            color: var(--dark);
            font-weight: 500;
        }

        .bar-val {
            color: var(--muted);
            font-weight: 600;
            font-size: 12px;
        }

        .bar-track {
            height: 8px;
            background: var(--accent-light);
            border-radius: 6px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: var(--accent);
            border-radius: 6px;
        }

        /* Donut-style status */
        .status-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .status-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .status-name {
            font-size: 13.5px;
            flex: 1;
        }

        .status-count {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            min-width: 36px;
            text-align: right;
        }

        .status-pct {
            font-size: 12px;
            color: var(--muted);
            min-width: 36px;
            text-align: right;
        }

        .status-track {
            width: 80px;
            height: 6px;
            background: var(--accent-light);
            border-radius: 4px;
            overflow: hidden;
        }

        .status-bar {
            height: 100%;
            border-radius: 4px;
        }

        /* Top products */
        .product-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .product-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .rank {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .rank-1 {
            background: #fef9c3;
            color: #a16207;
        }

        .rank-2 {
            background: #f1f5f9;
            color: #475569;
        }

        .rank-3 {
            background: #fef2f2;
            color: #b45309;
        }

        .rank-n {
            background: var(--accent-light);
            color: var(--accent);
        }

        .product-name {
            font-size: 13.5px;
            font-weight: 500;
            flex: 1;
        }

        .product-sold {
            font-weight: 700;
            font-size: 14px;
            color: var(--dark);
            white-space: nowrap;
        }

        /* Recent orders */
        .order-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            gap: 10px;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-id {
            font-weight: 700;
            color: var(--accent);
            font-family: monospace;
            font-size: 12px;
        }

        .order-name {
            font-size: 13px;
            font-weight: 500;
        }

        .order-amount {
            font-weight: 700;
            font-size: 14px;
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-wait {
            background: #fffbeb;
            color: #b45309;
        }

        .badge-ship {
            background: #f0fdf4;
            color: #15803d;
        }

        .badge-done {
            background: var(--accent-light);
            color: var(--accent);
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>📊 Thống kê</h1>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-label">Doanh thu tháng này</div>
            <div class="stat-value">{{ number_format($revenue) }}đ</div>
            <div class="stat-change up">▲ {{ number_format($percentChange)  }}% so tháng trước</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🛒</div>
            <div class="stat-label">Tổng đơn hàng</div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-change up">▲ {{ number_format($percentChangeOrders)  }}% so tháng trước</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-label">Khách hàng mới</div>
            <div class="stat-value">{{ $newUser }}</div>
            <div class="stat-change down">▼ {{number_format($percentChangeNewUser)  }}% so tháng trước</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-label">Sản phẩm bán ra</div>
            <div class="stat-value">{{ $countProductSold }}</div>
            <div class="stat-change up">▲ {{number_format($percentChangeProductSold) }}% so tháng trước</div>
        </div>
    </div>

    <!-- Doanh thu + Trạng thái đơn -->
    <div class="two-col">

        <div class="card">
            <div class="section-title">📅 Doanh thu theo tuần</div>
            <div class="bar-chart">
                @foreach($revenueWeek as $item)

                    @php
                        $percent = $maxRevenue ? ($item->revenue / $maxRevenue) * 100 : 0;
                    @endphp

                    <div class="bar-row">
                        <div class="bar-label-row">
                            <span class="bar-label">Thứ {{ $item->day }}</span>
                            <span class="bar-val">{{ number_format($item->revenue) }}đ</span>
                        </div>

                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>

                @endforeach

            </div>
        </div>

        <div class="card">
            <div class="section-title">🔄 Trạng thái đơn hàng</div>
            <div class="status-list">
                @foreach($orderStatusCounts as $status)
                    @php
                        $percent = ($status->count / $totalOrders) * 100;
                    @endphp

                    <div class="status-item">
                        <div class="status-dot" style="background:#fbbf24"></div>
                        <span class="status-name">{{ $status->status }}</span>
                        <div class="status-track">
                            <div class="status-bar" style="width:{{ $percent }}%;background:#fbbf24"></div>
                        </div>
                        <span class="status-count">{{ $status->count }}</span>
                        <span class="status-pct">{{number_format($percent)  }}%</span>
                @endforeach
                </div>

            </div>
        </div>

    </div>

    <!-- Top products + Recent orders -->
    <div class="two-col">

        <div class="card">
            <div class="section-title">🏆 Sản phẩm bán chạy</div>
            <div class="product-list">
                @php
                    $i = 1;
                @endphp
                @foreach($bestSellingProducts as $b)
                    <div class="product-item">
                        <div class="rank rank-{{ $i }}">{{ $i }}</div>
                        @php
                            $i++;
                        @endphp


                        <span class="product-name">{{$b->name }}</span>
                        <span class="product-sold">x{{ $b->total_sold }}</span>

                    </div>
                @endforeach

            </div>
        </div>

        <div class="card">
            <div class="section-title">🕐 Đơn hàng gần đây</div>
            <div class="order-list">
                @foreach($recentOrders as $order)
                <div class="order-item">
                    <div>
                        <div class="order-id">#{{ $order->id }}</div>
                        <div class="order-name">{{ $order->user->name }}</div>
                    </div>
                    <span class="badge badge-wait">{{ $order->status }}</span>
                    <span class="order-amount">{{ number_format($order->total_price ) }}đ</span>
                </div>
                @endforeach
                
                
            </div>
        </div>

    </div>

</body>

</html>