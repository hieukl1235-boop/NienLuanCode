<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap"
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
            --sidebar-bg: #162418;
            --sidebar-text: rgba(255, 255, 255, .65);
            --sidebar-hover: #1f5e2c;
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
            border-bottom: 1px solid rgba(255, 255, 255, .08);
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

        /* ── Nav ── */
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
            color: rgba(255, 255, 255, .25);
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
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: var(--white);
        }

        .nav-item.active {
            background: var(--accent);
            color: var(--white);
        }

        .nav-item .nav-icon {
            font-size: 17px;
            flex-shrink: 0;
            width: 22px;
            text-align: center;
        }

        .nav-item .nav-badge {
            margin-left: auto;
            background: var(--accent);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
        }

        .nav-item.active .nav-badge {
            background: rgba(255, 255, 255, .25);
        }

        /* ── Divider ── */
        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, .08);
            margin: 8px 12px;
        }

        /* ── Logout ── */
        .sidebar-footer {
            padding: 12px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, .5);
            background: transparent;
            border: none;
            cursor: pointer;
            width: 100%;
            font-family: 'DM Sans', sans-serif;
            transition: all .2s;
        }

        .btn-logout:hover {
            background: rgba(192, 57, 43, .2);
            color: #f87171;
        }

        /* ── Main Content ── */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* ── Top Bar ── */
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

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notif-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-size: 17px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
        }

        .notif-btn:hover {
            background: var(--accent-light);
            border-color: var(--accent);
        }

        .notif-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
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

        /* ── Dashboard Content ── */
        .content {
            padding: 32px 28px;
            flex: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: box-shadow .2s;
        }

        .stat-card:hover {
            box-shadow: 0 6px 24px rgba(42, 122, 59, .1);
        }

        .stat-icon {
            font-size: 26px;
            width: 48px;
            height: 48px;
            background: var(--accent-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--dark);
        }

        .welcome-card {
            background: linear-gradient(135deg, #1a5c28 0%, #2A7A3B 60%, #3a9e50 100%);
            border-radius: 16px;
            padding: 28px 32px;
            color: var(--white);
            margin-bottom: 28px;
        }

        .welcome-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .welcome-card p {
            font-size: 14px;
            color: rgba(255, 255, 255, .75);
        }

        /* ── Toast Success ── */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            background: #E4F4E7;
            border-left: 4px solid #2A7A3B;
            color: #162418;
            font-size: 14px;
            font-weight: 500;
            min-width: 280px;
            max-width: 380px;
            box-shadow: 0 8px 24px rgba(42, 122, 59, .15);
            pointer-events: all;
            animation: toastIn .3s ease forwards;
        }

        .toast.hiding {
            animation: toastOut .3s ease forwards;
        }

        .toast-icon {
            font-size: 18px;
            flex-shrink: 0;
        }

        .toast-msg {
            flex: 1;
        }

        .toast-close {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            color: #2A7A3B;
            opacity: .5;
            padding: 0;
            transition: opacity .2s;
        }

        .toast-close:hover {
            opacity: 1;
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes toastOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(20px);
            }
        }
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
                <button class="btn-logout">
                    <span>🚪</span>
                    Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <div class="topbar">
            <div class="topbar-title">Tổng quan</div>
            <div class="topbar-right">
                <button class="notif-btn">
                    🔔
                    <span class="notif-dot"></span>
                </button>
                <div class="admin-chip">👤 Admin</div>
            </div>
        </div>

        <div class="content">
            <div class="welcome-card">
                <h2>Chào mừng trở lại! 👋</h2>
                <p>Đây là bảng điều khiển quản trị HuuHieu Shop</p>
            </div>

        </div>
    </div>
    <div class="toast-container" id="toastContainer"></div>

    <script>
        function showToast(message, duration = 4000) {
            const t = document.createElement('div');
            t.className = 'toast';
            t.innerHTML = `
        <span class="toast-icon">✅</span>
        <span class="toast-msg">${message}</span>
        <button class="toast-close" onclick="hideToast(this.parentElement)">✕</button>`;
            document.getElementById('toastContainer').appendChild(t);
            if (duration > 0) setTimeout(() => hideToast(t), duration);
        }

        function hideToast(el) {
            el.classList.add('hiding');
            el.addEventListener('animationend', () => el.remove());
        }

        @if(session('success'))
            showToast(@json(session('success')));
        @endif
    </script>
</body>

</html>