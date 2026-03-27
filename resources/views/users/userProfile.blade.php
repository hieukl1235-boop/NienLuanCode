<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân</title>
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
            --bg: #EBF8FF;
            --white: #FFFFFF;
            --dark: #0A2540;
            --accent: #0081C8;
            --accent-light: #D6F1FC;
            --accent-mid: #B8DFF2;
            --muted: #4A7A9B;
            --border: #B8DFF2;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
            padding: 36px 16px 64px;
        }

        .page-wrapper {
            max-width: 520px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* ── Page Header ── */
        .page-header {
            display: flex;
            align-items: center;
            gap: 12px;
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
            flex-shrink: 0;
        }

        .back-btn:hover {
            background: var(--accent);
            color: var(--white);
            border-color: var(--accent);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
        }

        /* ── Avatar Card ── */
        .avatar-card {
            background: var(--accent);
            border-radius: 16px;
            padding: 28px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
            border: 2px solid rgba(255, 255, 255, .35);
        }

        .avatar-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 4px;
        }

        .avatar-info p {
            font-size: 13px;
            color: rgba(255, 255, 255, .7);
        }

        /* ── Card ── */
        .card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 129, 200, .07);
        }

        .card-header {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            background: var(--accent-light);
        }

        .card-header h3 {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .card-body {
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* ── Fields ── */
        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background: var(--white);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0, 129, 200, .1);
        }

        /* ── Submit Button ── */
        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all .25s;
            letter-spacing: .02em;
            margin-top: 4px;
        }

        .btn-submit:hover {
            background: #005FA3;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 129, 200, .3);
        }

        /* ── Address Card ── */
        .address-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 129, 200, .07);
            overflow: hidden;
        }

        .address-body {
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .address-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .address-icon {
            font-size: 22px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .address-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .address-text {
            font-size: 14px;
            font-weight: 500;
            color: var(--dark);
            line-height: 1.5;
        }

        .btn-address {
            flex-shrink: 0;
            padding: 9px 18px;
            background: var(--white);
            color: var(--accent);
            border: 1.5px solid var(--accent-mid);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all .2s;
        }

        .btn-address:hover {
            background: var(--accent-light);
            border-color: var(--accent);
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- Header -->
        <div class="page-header">
            <button class="back-btn" onclick="history.back()">&#8592;</button>
            <h1 class="page-title">Thông tin cá nhân</h1>
        </div>
        @if(session('success'))
            <div class="alert alert-success" style="color: greenyellow">
                {{ session('success') }}
            </div>
        @endif
         @if(session('error'))
                    <div class="alert alert-success" style="color: red">
                        {{ session('error') }}

                </div>@endif
        <!-- Avatar -->
        <div class="avatar-card">
            <div class="avatar">👤</div>
            <div class="avatar-info">
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>
            </div>
        </div>

        <!-- Form cập nhật -->
        <div class="card">
            <div class="card-header">
                <h3>✏️ Chỉnh sửa thông tin</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('user.Updateprofile') }}" method="POST">
                    @csrf

                    <div class="field" style="margin-bottom: 16px;">
                        <label for="name">Họ và tên</label>
                        <input type="text" id="name" name="name" value="{{ $user->name }}">
                    </div>

                    {{-- <div class="field" style="margin-bottom: 16px;">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}">
                    </div> --}}

                    <div class="field" style="margin-bottom: 16px;">
                        <label for="phone">Số điện thoại</label>
                        <input type="text" id="phone" name="phone" value="{{ $profile->phone ?? 'không có ' }}">
                    </div>

                    <button type="submit" class="btn-submit">💾 Cập nhật thông tin</button>
                </form>
            </div>
        </div>

        <!-- Địa chỉ -->
        <div class="address-card">
            <div class="card-header">
                <h3>📍 Địa chỉ giao hàng</h3>
            </div>
            <div class="address-body">
                <div class="address-info">
                    <div class="address-icon">🏠</div>
                    <div>
                        <div class="address-label">Địa chỉ hiện tại</div>
                        <div class="address-text">{{ $address->ward ?? 'Xã null' }} ,
                            {{ $address->district ?? 'Huyện null' }} , {{ $address->province ?? 'Tỉnh null' }}
                        </div>
                    </div>
                </div>
                <a href="{{ route('user.add_address_view') }}" class="btn-address">✏️ Cập nhật</a>
            </div>
        </div>

    </div>

</body>

</html>