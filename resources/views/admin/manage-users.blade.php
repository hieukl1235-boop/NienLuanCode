<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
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
            margin-bottom: 24px;
            flex-wrap: wrap;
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

        .search-box {
            display: flex;
            align-items: center;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            background: var(--white);
            overflow: hidden;
            transition: border-color .2s;
        }

        .search-box:focus-within {
            border-color: var(--accent);
        }

        .search-box span {
            padding: 0 10px;
            font-size: 15px;
            color: var(--muted);
        }

        .search-box input {
            border: none;
            outline: none;
            padding: 9px 12px 9px 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: var(--dark);
            background: transparent;
            width: 180px;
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
            white-space: nowrap;
            transition: all .2s;
        }

        .btn-add:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
        }

        /* Table */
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
            min-width: 650px;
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
            white-space: nowrap;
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

        /* User cell */
        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            color: var(--white);
            font-size: 15px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-email {
            font-size: 12px;
            color: var(--muted);
        }

        .phone-text {
            font-size: 13px;
            color: var(--muted);
        }

        .date-text {
            font-size: 12.5px;
            color: var(--muted);
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge-active {
            background: var(--accent-light);
            color: var(--accent);
        }

        .badge-blocked {
            background: #fef2f2;
            color: #b91c1c;
        }

        /* Role select */
        .role-select {
            padding: 5px 9px;
            border-radius: 8px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            color: var(--dark);
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }

        .role-select:focus {
            border-color: var(--accent);
        }

        /* Action buttons */
        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1.5px solid var(--border);
            background: var(--white);
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .15s;
        }

        .btn-icon:hover {
            background: var(--accent-light);
            border-color: var(--accent);
        }

        .btn-icon.red:hover {
            background: #fef2f2;
            border-color: #fecaca;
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
            max-width: 420px;
            margin: 16px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .2);
            animation: slideUp .2s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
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
            display: flex;
            flex-direction: column;
            gap: 14px;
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

        .field input,
        .field select {
            padding: 10px 13px;
            border-radius: 9px;
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            outline: none;
            transition: border-color .2s;
        }

        .field input:focus,
        .field select:focus {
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

        /* Confirm modal */
        .confirm-text {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.6;
            padding: 22px;
        }

        .confirm-text strong {
            color: var(--dark);
        }

        .btn-delete-confirm {
            padding: 9px 20px;
            border-radius: 9px;
            border: none;
            background: #b91c1c;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-delete-confirm:hover {
            background: #991b1b;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>👥 Quản lý người dùng</h1>
        <div class="search-box">
            <span>🔍</span>
            <input type="text" placeholder="Tìm tên, email..." oninput="searchUsers(this.value)">
        </div>
        <button class="btn-add" onclick="openAddModal()">➕ Thêm người dùng</button>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Người dùng</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày đăng ký</th>
                    <th>Thao tác</th>
                    <th>Tình trạng</th>
                </tr>
            </thead>
            <tbody id="userTable">
                @if(session('success'))
                    <tr>
                        <td colspan="8" style="color:green;text-align:center;padding:10px 0">
                            {{ session('success') }}
                        </td>
                    </tr>
                @endif
                @if(session('error'))
                    <tr>
                        <td colspan="8" style="color:red;text-align:center;padding:10px 0">
                            {{ session('error') }}
                        </td>
                    </tr>
                @endif
                @foreach($users as $u)

                    <tr data-name="{{ $u->name }}">
                        <td style="color:var(--muted);font-size:13px">{{ $u->id }}</td>
                        <td>
                            <div class="user-cell">
                                <div class="avatar" style="background:#2A7A3B">A</div>
                                <div>
                                    <div class="user-name">{{ $u->name }}</div>
                                    <div class="user-email">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="phone-text">{{ $u->userProfile->phone ?? 'Chưa có' }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.update_role', $u->id) }}">
                                @csrf
                                <select class="role-select" name="role">
                                    <option value="user" {{ $u->role == 'user' ? 'selected' : '' }}>Khách hàng</option>
                                    <option value="admin" {{ $u->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                <button type="submit">Cập nhật</button>
                            </form>
                        </td>
                        <td>
                            @if($u->status == 1)
                                <span class="badge badge-active">Hoạt động</span>
                            @else
                                <span class="badge badge-blocked">Bị khóa</span>
                            @endif
                        </td>
                        <td><span class="date-text">{{ $u->created_at->format('d/m/y') }}</span></td>
                        <td>
                            <div class="actions">
                                <form method="POST" action="{{ route('admin.delete_user', $u->id) }}"
                                    onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này không? Hành động này không thể hoàn tác.')">
                                    @csrf

                                    <button class="btn-icon red" title="Xóa">🗑</button>
                                </form>
                            </div>
                        </td>
                        <td>
                            @if($u->status == 1)
                                <form method="POST" action="{{ route('admin.lock_user', $u->id) }}">
                                    @csrf
                                    <button class="btn-icon red" title="Khóa tài khoản">🔒</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.unlock_user', $u->id) }}">
                                    @csrf
                                    <button class="btn-icon" title="Mở khóa tài khoản">🔓</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal: Thêm người dùng -->
    <div class="modal-overlay" id="addModal">
        <div class="modal">
            <div class="modal-head">
                <h2>➕ Thêm người dùng</h2>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.insert_user') }}">
                @csrf
                <div class="modal-body">
                    <div class="field">
                        <label>Họ tên</label>
                        <input type="text" name="name" placeholder="Nhập họ tên...">
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="Nhập email...">
                    </div>
                    <div class="field">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone" placeholder="Nhập số điện thoại...">
                    </div>
                    <div class="field">
                        <label>Mật khẩu</label>
                        <input type="password" name="password" placeholder="Nhập mật khẩu...">
                    </div>
                    <div class="field">
                        <label>Vai trò</label>

                        <select name="role">

                            <option value="user">Khách hàng</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-cancel" onclick="closeModal('addModal')">Hủy</button>
                    <button class="btn-save">💾 Lưu</button>
                </div>
            </form>

        </div>
    </div>

    <!-- Modal: Xác nhận xóa -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <div class="modal-head" style="background:#b91c1c">
                <h2>🗑 Xác nhận xóa</h2>
                <button class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
            </div>
            <div class="confirm-text">
                Bạn có chắc muốn xóa người dùng <strong id="deleteTarget"></strong> không? Hành động này không thể hoàn
                tác.
            </div>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeModal('deleteModal')">Hủy</button>
                <button class="btn-delete-confirm">🗑 Xóa</button>
            </div>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.add('open');
        }
        function openDeleteModal(name) {
            document.getElementById('deleteTarget').textContent = name;
            document.getElementById('deleteModal').classList.add('open');
        }
        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }
        // Close on overlay click
        document.querySelectorAll('.modal-overlay').forEach(el => {
            el.addEventListener('click', function (e) {
                if (e.target === this) this.classList.remove('open');
            });
        });
        // Search
        function searchUsers(val) {
            const q = val.toLowerCase();
            document.querySelectorAll('#userTable tr').forEach(row => {
                row.style.display = row.dataset.name.includes(q) ? '' : 'none';
            });
        }
    </script>

</body>

</html>