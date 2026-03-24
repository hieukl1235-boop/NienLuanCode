<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý thương hiệu</title>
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

        .btn-add {
            padding: 9px 18px;
            border-radius: 10px;
            background: var(--accent);
            color: var(--white);
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-add:hover {
            background: #1f5e2c;
        }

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
            min-width: 360px;
        }

        thead {
            background: var(--accent-light);
        }

        th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1.5px solid var(--border);
        }

        td {
            padding: 13px 16px;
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

        .brand-name {
            font-weight: 600;
        }

        .brand-count {
            font-size: 12.5px;
            color: var(--muted);
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .btn-edit {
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

        .btn-edit:hover {
            background: var(--accent-mid);
        }

        .btn-delete {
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

        .btn-delete:hover {
            background: #fecaca;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(22, 36, 24, .5);
            z-index: 100;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: 16px;
            width: 100%;
            max-width: 380px;
            margin: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .2);
            animation: slideUp .2s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(16px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-head {
            background: var(--accent);
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-head h2 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--white);
        }

        .modal-close {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, .7);
            font-size: 22px;
            cursor: pointer;
            line-height: 1;
        }

        .modal-close:hover {
            color: var(--white);
        }

        .modal-body {
            padding: 22px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .field input {
            padding: 10px 13px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            outline: none;
            transition: border-color .2s;
        }

        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42, 122, 59, .1);
        }

        .modal-footer {
            padding: 0 22px 22px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-cancel {
            padding: 9px 18px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            background: var(--white);
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel:hover {
            background: var(--bg);
        }

        .btn-save {
            padding: 9px 20px;
            border-radius: 9px;
            border: none;
            background: var(--accent);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-save:hover {
            background: #1f5e2c;
        }
    </style>
</head>

<body>

    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>🏷️ Quản lý thương hiệu</h1>
        <form action="{{ route('admin.viewInsertbrand') }}" method="get">
            @csrf
             <button class="btn-add" onclick="document.getElementById('addModal').classList.add('open')">➕ Thêm</button>
        </form>
       
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên thương hiệu</th>
                    <th>Số sản phẩm</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach($brands as $b)
                    <tr>
                        <td style="color:var(--muted);font-size:13px">{{ $i }}</td>
                        @php
                            $i++;
                        @endphp
                        <td><span class="brand-name">{{$b->name}}</span></td>
                        <td><span class="brand-count">{{ $b->total }} sản phẩm</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.viewupbrand', $b->id) }}" class="btn-edit">✏️ Sửa</a>
                                <form action="{{ route('admin.delete-brand',$b->id) }}" method="post">
                                    @csrf
                                    <button class="btn-delete" onclick="return confirm('Xóa thương hiệu này?')">🗑 Xóa</button>
                                </form>
                                
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>