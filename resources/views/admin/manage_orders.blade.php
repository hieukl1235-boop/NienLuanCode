<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý đơn hàng</title>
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

        /* ── Header ── */
        .page-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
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
            flex: 1;
        }

        .status-select {
            padding: 9px 14px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: var(--dark);
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }

        .status-select:focus {
            border-color: var(--accent);
        }

        /* ── Table ── */
        .table-wrap {
            background: var(--white);
            border-radius: 14px;
            border: 1px solid var(--border);
            overflow-x: auto;
            box-shadow: 0 4px 20px rgba(42, 122, 59, .07);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: var(--accent-light);
        }

        th {
            padding: 12px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1.5px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f4faf5;
        }

        .order-id {
            font-weight: 700;
            color: var(--accent);
            font-family: monospace;
        }

        .customer-name {
            font-weight: 600;
        }

        .address-text {
            font-size: 12.5px;
            color: var(--muted);
            max-width: 200px;
            line-height: 1.4;
        }

        .total {
            font-weight: 700;
        }

        /* ── Badges ── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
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

        /* ── Buttons ── */
        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 5px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            border: 1.5px solid var(--accent-mid);
            background: var(--accent-light);
            color: var(--accent);
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background .15s;
        }

        .btn-action:hover {
            background: var(--accent-mid);
        }

        .btn-danger {
            padding: 5px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            border: 1.5px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background .15s;
        }

        .btn-danger:hover {
            background: #fecaca;
        }
    </style>
</head>

<body>

    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>🛒 Quản lý đơn hàng</h1>
        <select id="statusFilter" class="status-select" onchange="filterOrders()">
            <option value="all">Tất cả</option>
            <option value="Chờ xác nhận">Chờ xác nhận</option>
            <option value="Đang vận chuyển">Đang vận chuyển</option>
            <option value="Đã nhận">Đã nhận</option>
            <option value="Đã hủy">Đã hủy</option>
        </select>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Địa chỉ</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody id="orderTable">

                @foreach($orders as $order)

                    @if($order->status == 'Chờ xác nhận')
                        <tr data-status="Chờ xác nhận">
                            <td><span class="order-id">#{{ $order->id }}</span></td>
                            <td>
                                <span class="customer-name">{{ $order->user->name }}</span><br>
                                <span style="font-size:12px;color:var(--muted)">{{ $order->user->userProfile->phone }}</span>
                            </td>
                            <td>
                                @foreach($order->user->addresses as $address)
                                    <span class="address-text">{{ $address->ward }}, {{ $address->district }},
                                        {{ $address->province }}</span>
                                @endforeach
                            </td>
                            <td><span class="total">{{ number_format($order->total_price) }}đ</span></td>
                            <td><span class="badge badge-wait">Chờ xác nhận</span></td>
                            <td>
                                <div class="actions">
                                    <form action="{{ route('admin.confirm_order', $order->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action"
                                            onclick="return confirm('Bạn có muốn xác nhận đơn hàng này?')">✅ Xác nhận</button>
                                    </form>
                                    <form action="{{ route('admin.cancel_order', $order->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-danger"
                                            onclick="return confirm('Bạn có muốn hủy đơn hàng này?')">❌ Từ chối</button>
                                    </form>
                                    <form action="{{ route('admin.order_items', $order->id) }}" method="GET" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action">Chi tiết</button>
                                   </form>
                                </div>
                            </td>
                        </tr>

                    @elseif($order->status == 'Đang giao hàng')
                        <tr data-status="Đang vận chuyển">
                            <td><span class="order-id">#{{ $order->id }}</span></td>
                            <td>
                                <span class="customer-name">{{ $order->user->name }}</span><br>
                                <span style="font-size:12px;color:var(--muted)">{{ $order->user->userProfile->phone }}</span>
                            </td>
                            <td>
                                @foreach($order->user->addresses as $address)
                                    <span class="address-text">{{ $address->ward }}, {{ $address->district }},
                                        {{ $address->province }}</span>
                                @endforeach
                            </td>
                            <td><span class="total">{{ number_format($order->total_price) }}đ</span></td>
                            <td><span class="badge badge-process">Đang giao hàng</span></td>
                            <td>
                                <div class="actions">
                                    <form action="{{ route('admin.order_items', $order->id) }}" method="GET" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action">Chi tiết</button>
                                   </form>
                                    <form action="{{ route('admin.delivery_success', $order->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action"
                                            onclick="return confirm('Xác nhận đã giao hàng thành công?')">✅ Giao thành công</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @elseif($order->status == 'Đã nhận')
                        <tr data-status="Đã nhận">
                            <td><span class="order-id">#{{ $order->id }}</span></td>
                            <td>
                                <span class="customer-name">{{ $order->user->name }}</span><br>
                                <span style="font-size:12px;color:var(--muted)">{{ $order->user->userProfile->phone }}</span>
                            </td>
                            <td>
                                @foreach($order->user->addresses as $address)
                                    <span class="address-text">{{ $address->ward }}, {{ $address->district }},
                                        {{ $address->province }}</span>
                                @endforeach
                            </td>
                            <td><span class="total">{{ number_format($order->total_price) }}đ</span></td>
                            <td><span class="badge badge-done">Đã nhận</span></td>
                            <td>
                                <div class="actions">
                                    <form action="{{ route('admin.order_items', $order->id) }}" method="GET" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action">Chi tiết</button>
                                   </form>
                                </div>
                            </td>
                        </tr>

                    @elseif($order->status == 'Đã hủy')
                        <tr data-status="Đã hủy">
                            <td><span class="order-id">#{{ $order->id }}</span></td>
                            <td>
                                <span class="customer-name">{{ $order->user->name }}</span><br>
                                <span style="font-size:12px;color:var(--muted)">{{ $order->user->userProfile->phone }}</span>
                            </td>
                            <td>
                                @foreach($order->user->addresses as $address)
                                    <span class="address-text">{{ $address->ward }}, {{ $address->district }},
                                        {{ $address->province }}</span>
                                @endforeach
                            </td>
                            <td><span class="total">{{ number_format($order->total_price) }}đ</span></td>
                            <td><span class="badge badge-cancel">Đã hủy</span></td>
                            <td>
                                <div class="actions">
                                   <form action="{{ route('admin.order_items', $order->id) }}" method="GET" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-action">Chi tiết</button>
                                   </form>
                                </div>
                            </td>
                        </tr>

                    @endif
                @endforeach

            </tbody>
        </table>
    </div>

    <script>
        function filterOrders() {
            const val = document.getElementById('statusFilter').value;
            document.querySelectorAll('#orderTable tr').forEach(row => {
                row.style.display = (val === 'all' || row.dataset.status === val) ? '' : 'none';
            });
        }
    </script>

</body>

</html>