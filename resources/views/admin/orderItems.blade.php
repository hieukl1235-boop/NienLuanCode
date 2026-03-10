<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng</title>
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
            max-width: 860px;
            margin: 0 auto;
        }

        /* ── Header ── */
        .page-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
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
            flex-shrink: 0;
            transition: all .2s;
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
            flex: 1;
        }

        .order-id-chip {
            font-family: monospace;
            font-size: 13px;
            font-weight: 700;
            background: var(--accent-light);
            color: var(--accent);
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid var(--accent-mid);
        }

        /* ── Card ── */
        .card {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid var(--border);
            margin-bottom: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(42, 122, 59, .06);
        }

        .card-head {
            background: var(--accent-light);
            padding: 13px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-body {
            padding: 18px;
        }

        /* ── Info Grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }

        .info-value.muted {
            font-weight: 400;
            color: var(--muted);
        }

        /* ── Status Badge ── */
        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-wait {
            background: #fffbeb;
            color: #b45309;
        }

        .badge-process {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .badge-done {
            background: var(--accent-light);
            color: var(--accent);
        }

        .badge-cancel {
            background: #fef2f2;
            color: #b91c1c;
        }

        /* ── Product List ── */
        .product-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
        }

        .product-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .product-item:first-child {
            padding-top: 0;
        }

        .product-img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: var(--accent-light);
            object-fit: cover;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            font-size: 14px;
        }

        .product-variant {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .product-variant span {
            background: var(--accent-light);
            color: var(--accent);
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 11px;
        }

        .product-qty {
            font-size: 13px;
            color: var(--muted);
            white-space: nowrap;
        }

        .product-price {
            font-weight: 700;
            font-size: 14px;
            color: var(--dark);
            white-space: nowrap;
        }

        /* ── Summary ── */
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            font-size: 14px;
            border-bottom: 1px dashed var(--border);
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-row .label {
            color: var(--muted);
        }

        .summary-row .value {
            font-weight: 600;
        }

        .summary-row.total-row {
            padding-top: 12px;
            margin-top: 4px;
            border-top: 1.5px solid var(--border);
            border-bottom: none;
        }

        .summary-row.total-row .label {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
        }

        .summary-row.total-row .value {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--accent);
        }

        /* ── Action Buttons ── */
        .btn-row {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 22px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all .2s;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--white);
            border: none;
        }

        .btn-primary:hover {
            background: #1f5e2c;
        }

        .btn-outline {
            background: var(--white);
            color: var(--accent);
            border: 1.5px solid var(--accent-mid);
        }

        .btn-outline:hover {
            background: var(--accent-light);
        }

        .btn-red {
            background: #fef2f2;
            color: #b91c1c;
            border: 1.5px solid #fecaca;
        }

        .btn-red:hover {
            background: #fecaca;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>Chi tiết đơn hàng</h1>
        <span class="order-id-chip">#1042</span>
    </div>

    <!-- Thông tin đơn hàng + trạng thái -->
    <div class="card">
        <div class="card-head">📋 Thông tin đơn hàng</div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Mã đơn hàng</span>
                    <span class="info-value">#{{ $order->id }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Ngày đặt</span>
                    <span class="info-value muted">{{ $order->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Trạng thái</span>
                    <span class="info-value"><span class="badge badge-wait">{{ $order->status}}</span></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phương thức thanh toán</span>
                    <span class="info-value muted">Thanh toán khi nhận hàng</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Thông tin khách hàng -->
    <div class="card">
        <div class="card-head">👤 Khách hàng</div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Họ tên</span>
                    <span class="info-value">{{ $order->user->name }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Số điện thoại</span>
                    <span class="info-value muted">{{ $order->user->userProfile->phone }}</span>
                </div>
                <div class="info-item" style="grid-column: span 2;">
                    <span class="info-label">Địa chỉ giao hàng</span>
                    @foreach($order->user->addresses as $address)
                        <span class="info-value muted">{{ $address->ward }},
                            {{ $address->district }},
                            {{ $address->province }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Sản phẩm -->
    <div class="card">
        <div class="card-head">📦 Sản phẩm</div>
        <div class="card-body">
            @foreach($order->orderItems as $item)

                <div class="product-item">
                    @foreach($item->variant->variantImages as $image)
                        <img class="product-img" src="{{ asset('storage/images/variants/' . $image->image_url) }}"></img>
                    @endforeach
                    <div class="product-info">
                        <div class="product-name">{{ $item->variant->product->name }}</div>
                        <div class="product-variant"> <span>
                                @foreach($item->variant->variantAttributes as $attr)
                                    {{ $attr->attributeValue->value }}
                                @endforeach

                            </span></div>
                    </div>
                    <div class="product-qty">x {{ $item->quantity }}</div>
                    <div class="product-price">{{ number_format($item->price) }}đ</div>
                </div>
            @endforeach


        </div>
    </div>

    <!-- Tổng tiền -->
    <div class="card">
        <div class="card-head">💰 Tổng kết</div>
        <div class="card-body">
            <div class="summary-row">
                <span class="label">Tạm tính</span>
                <span class="value">{{ number_format($order->total_price) }}đ</span>
            </div>
            <div class="summary-row">
                <span class="label">Phí vận chuyển</span>
                <span class="value">0đ</span>
            </div>
            <div class="summary-row">
                <span class="label">Giảm giá</span>
                <span class="value" style="color:#b91c1c">— 0đ</span>
            </div>
            <div class="summary-row total-row">
                <span class="label">Tổng cộng</span>
                <span class="value">{{ number_format($order->total_price) }}đ</span>
            </div>
        </div>
    </div>

    <!-- Nút hành động -->
    <div class="btn-row">
        @if($order->status == 'Chờ xác nhận')
            <form action="{{ route('admin.confirm_order', $order->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-action" onclick="return confirm('Bạn có muốn xác nhận đơn hàng này?')">✅
                    Xác nhận</button>
            </form>
            <form action="{{ route('admin.cancel_order', $order->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-danger" onclick="return confirm('Bạn có muốn hủy đơn hàng này?')">❌ Từ
                    chối</button>
        </form>@endif
    </div>

</body>

</html>