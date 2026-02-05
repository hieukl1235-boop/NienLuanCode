<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Văn Phòng Phẩm</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .logo {
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .logo h2 {
            font-size: 22px;
            font-weight: 600;
        }

        .logo p {
            font-size: 12px;
            color: #95a5a6;
            margin-top: 5px;
        }

        .menu-item {
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background: rgba(255,255,255,0.1);
            border-left-color: #3498db;
        }

        .menu-item.active {
            background: rgba(52, 152, 219, 0.2);
            border-left-color: #3498db;
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            display: inline-block;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 0;
        }

        .header {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 24px;
            color: #2c3e50;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2ecc71);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .content {
            padding: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-title {
            font-size: 14px;
            color: #7f8c8d;
            font-weight: 500;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-change {
            font-size: 13px;
            color: #27ae60;
        }

        .stat-change.negative {
            color: #e74c3c;
        }

        .chart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .chart-card h3 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .chart-placeholder {
            height: 250px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f8c8d;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-header h3 {
            font-size: 18px;
            color: #2c3e50;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9, #2471a3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 14px;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status.completed {
            background: #d5f4e6;
            color: #27ae60;
        }

        .status.pending {
            background: #fff3cd;
            color: #f39c12;
        }

        .status.cancelled {
            background: #f8d7da;
            color: #e74c3c;
        }

        @media (max-width: 968px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .logo p,
            .menu-item span {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }

            .chart-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .user-info span {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <div class="logo">
                <h2>📚 VPP Store</h2>
                <p>Quản Lý Hệ Thống</p>
            </div>
            <nav>
                <div class="menu-item active">
                    <span class="menu-icon">📊</span>
                    <span>Tổng Quan</span>
                </div>
                <div class="menu-item">
                    <span class="menu-icon">📦</span>
                    <span>Sản Phẩm</span>
                </div>
                <div class="menu-item">
                    <span class="menu-icon">🛒</span>
                    <span>Đơn Hàng</span>
                </div>
                <div class="menu-item">
                    <span class="menu-icon">👥</span>
                    <span>Khách Hàng</span>
                </div>
                <div class="menu-item">
                    <span class="menu-icon">📈</span>
                    <span>Báo Cáo</span>
                </div>
                <div class="menu-item">
                    <span class="menu-icon">💰</span>
                    <span>Tài Chính</span>
                </div>
                <div class="menu-item">
                    <span class="menu-icon">⚙️</span>
                    <span>Cài Đặt</span>
                </div>
            </nav>
        </aside>

        <main class="main-content">
            <header class="header">
                <h1>Tổng Quan</h1>
                <div class="user-info">
                    <span>Xin chào, <strong>Admin</strong></span>
                    <div class="user-avatar">A</div>
                </div>
            </header>

            <div class="content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-title">Tổng Doanh Thu</div>
                                <div class="stat-value">125,450,000₫</div>
                                <div class="stat-change">↑ 12.5% so với tháng trước</div>
                            </div>
                            <div class="stat-icon blue">💰</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-title">Đơn Hàng</div>
                                <div class="stat-value">1,248</div>
                                <div class="stat-change">↑ 8.2% so với tháng trước</div>
                            </div>
                            <div class="stat-icon green">🛒</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-title">Sản Phẩm</div>
                                <div class="stat-value">856</div>
                                <div class="stat-change">↑ 15 sản phẩm mới</div>
                            </div>
                            <div class="stat-icon orange">📦</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <div class="stat-title">Khách Hàng</div>
                                <div class="stat-value">3,421</div>
                                <div class="stat-change">↑ 23.1% so với tháng trước</div>
                            </div>
                            <div class="stat-icon red">👥</div>
                        </div>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="chart-card">
                        <h3>Doanh Thu Theo Tháng</h3>
                        <div class="chart-placeholder">Biểu đồ doanh thu</div>
                    </div>
                    <div class="chart-card">
                        <h3>Sản Phẩm Bán Chạy</h3>
                        <div class="chart-placeholder">Top sản phẩm</div>
                    </div>
                </div>

                <div class="table-container">
                    <div class="table-header">
                        <h3>Đơn Hàng Gần Đây</h3>
                        <button class="btn btn-primary">Xem Tất Cả</button>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Mã ĐH</th>
                                <th>Khách Hàng</th>
                                <th>Sản Phẩm</th>
                                <th>Tổng Tiền</th>
                                <th>Trạng Thái</th>
                                <th>Ngày Đặt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#DH001</td>
                                <td>Nguyễn Văn A</td>
                                <td>Bút bi, Vở viết</td>
                                <td>150,000₫</td>
                                <td><span class="status completed">Hoàn Thành</span></td>
                                <td>15/01/2026</td>
                            </tr>
                            <tr>
                                <td>#DH002</td>
                                <td>Trần Thị B</td>
                                <td>Giấy A4, Bìa hồ sơ</td>
                                <td>320,000₫</td>
                                <td><span class="status pending">Đang Xử Lý</span></td>
                                <td>15/01/2026</td>
                            </tr>
                            <tr>
                                <td>#DH003</td>
                                <td>Lê Văn C</td>
                                <td>Bút chì, Tẩy</td>
                                <td>85,000₫</td>
                                <td><span class="status completed">Hoàn Thành</span></td>
                                <td>14/01/2026</td>
                            </tr>
                            <tr>
                                <td>#DH004</td>
                                <td>Phạm Thị D</td>
                                <td>Sổ tay, Bút máy</td>
                                <td>450,000₫</td>
                                <td><span class="status cancelled">Đã Hủy</span></td>
                                <td>14/01/2026</td>
                            </tr>
                            <tr>
                                <td>#DH005</td>
                                <td>Hoàng Văn E</td>
                                <td>Kéo, Dao rọc giấy</td>
                                <td>180,000₫</td>
                                <td><span class="status pending">Đang Xử Lý</span></td>
                                <td>13/01/2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>