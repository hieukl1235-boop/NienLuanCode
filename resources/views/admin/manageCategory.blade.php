<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý danh mục</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #F2F8F3;
            --white:        #FFFFFF;
            --dark:         #162418;
            --accent:       #2A7A3B;
            --accent-light: #E4F4E7;
            --accent-mid:   #C2E3C8;
            --muted:        #5C7A62;
            --border:       #D0E8D5;
            --sidebar-bg:   #162418;
            --sidebar-text: rgba(255,255,255,.65);
            --sidebar-hover:#1f5e2c;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-logo h1 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 700;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-logo p {
            font-size: 11px;
            color: var(--accent-mid);
            margin-top: 4px;
            letter-spacing: .05em;
            text-transform: uppercase;
        }
        .sidebar-nav {
            padding: 16px 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: rgba(255,255,255,.25);
            padding: 12px 12px 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: var(--sidebar-text);
            transition: all .2s;
            cursor: pointer;
        }
        .nav-item:hover { background: var(--sidebar-hover); color: var(--white); }
        .nav-item.active { background: var(--accent); color: var(--white); }
        .nav-item .nav-icon { font-size: 17px; flex-shrink: 0; width: 22px; text-align: center; }
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,.5);
            background: transparent;
            border: none;
            cursor: pointer;
            width: 100%;
            font-family: 'DM Sans', sans-serif;
            transition: all .2s;
        }
        .btn-logout:hover { background: rgba(192,57,43,.2); color: #f87171; }

        /* ── Main ── */
        .main { flex: 1; display: flex; flex-direction: column; }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
        }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .notif-btn {
            position: relative;
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-size: 17px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s;
        }
        .notif-btn:hover { background: var(--accent-light); border-color: var(--accent); }
        .notif-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid var(--white);
        }
        .admin-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            background: var(--accent-light);
            border: 1.5px solid var(--accent-mid);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent);
        }

        /* ── Content ── */
        .content { padding: 32px 28px; flex: 1; }

        .content-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .content-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--dark);
        }
        .btn-add {
            padding: 10px 20px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-add:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(42,122,59,.3);
        }

        /* ── Table ── */
        .table-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(42,122,59,.07);
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--accent-light); }
        th {
            padding: 13px 18px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1.5px solid var(--border);
        }
        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr { transition: background .15s; }
        tbody tr:hover { background: var(--accent-light); }

        .row-num {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
        }
        .category-name {
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .category-name::before {
            content: '🗂️';
            font-size: 16px;
        }

        .actions { display: flex; gap: 8px; }
        .btn-edit {
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            border: 1.5px solid var(--accent-mid);
            background: var(--accent-light);
            color: var(--accent);
            transition: all .2s;
        }
        .btn-edit:hover { background: var(--accent-mid); }
        .btn-delete {
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            border: 1.5px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
            transition: all .2s;
        }
        .btn-delete:hover { background: #fecaca; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h1>📚 HuuHieu</h1>
            <p>Bảng điều khiển</p>
        </div>
        <nav class="sidebar-nav">
           <div class="nav-section-label">Quản lý</div>

            <a href="{{ route('admin.manage_products') }}" class="nav-item ">
                <span class="nav-icon">📦</span>
                Quản lý sản phẩm
            </a>
            <a href="{{ route('admin.manage_category') }}" class="nav-item">
                <span class="nav-icon">🗂️</span>
                Quản lý danh mục
            </a>
            <a href="{{ route('admin.manage_orders') }}" class="nav-item">
                <span class="nav-icon">🛒</span>
                Quản lý đơn hàng
            </a>
            <a href="{{ route('admin.manage_users') }}" class="nav-item">
                <span class="nav-icon">👥</span>
                Quản lý người dùng
            </a>

            <div class="nav-section-label">Nội dung</div>

            <a href="{{ route('admin.manage_discount') }}" class="nav-item">
                <span class="nav-icon">🏷️</span>
                Quản lý khuyến mãi
            </a>
            <a href="{{ route('admin.form_create_notification') }}" class="nav-item">
                <span class="nav-icon">🔔</span>
                Tạo thông báo
            </a>
            <a href="{{ route('admin.trademark') }}" class="nav-item">
                <span class="nav-icon">🗂️</span>

                Quản lí thương hiệu
            </a>
            <a href="{{ route('admin.potential_customers') }}" class="nav-item">
                <span class="nav-icon">👥</span>

                Khách hàng tiềm năng
            </a>

            <div class="nav-section-label">Báo cáo</div>

            <a href="{{ route('admin.statistical') }}" class="nav-item">
                <span class="nav-icon">📊</span>
                Thống kê
            </a>
        </nav>
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('user.logout') }}" novalidate>
                @csrf
                <button class="btn-logout"><span>🚪</span> Đăng xuất</button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <div class="topbar">
            <div class="topbar-title">Quản lý danh mục</div>
            <div class="topbar-right">
                <button class="notif-btn">🔔<span class="notif-dot"></span></button>
                <div class="admin-chip">👤 Admin</div>
            </div>
        </div>

        <div class="content">
            <div class="content-header">
                <h2>Danh sách danh mục</h2>
                <a href="{{ route('admin.insert_category') }}">
                     <button class="btn-add">➕ Thêm danh mục</button>
                </a>
               
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên danh mục</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category as $index => $c)
                            <tr>
                                <td><span class="row-num">{{ $index + 1 }}</span></td>
                                <td><span class="category-name">{{ $c->name }}</span></td>
                                <td>
                                    <div class="actions">
                                        <form method="get" action="{{ route('admin.update_category', $c->id) }}">
                                            @csrf
                                            <button type="submit" class="btn-edit">✏️ Sửa</button>
                                        </form>
                                        <form method="post" action="{{ route('admin.delete_category', $c->id) }}">
                                            @csrf
                                            <button type="submit" class="btn-delete" onclick="return confirm('Xóa danh mục này?')">🗑 Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>