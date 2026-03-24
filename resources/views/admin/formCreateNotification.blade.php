<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo thông báo</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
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
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); padding: 28px 24px 60px; }

        .page-header { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
        .back-btn {
            width: 38px; height: 38px; border-radius: 10px;
            border: 1.5px solid var(--border); background: var(--white);
            color: var(--accent); font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all .2s;
        }
        .back-btn:hover { background: var(--accent); color: var(--white); border-color: var(--accent); }
        .page-header h1 { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; }

        .card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(42,122,59,.07);
            max-width: 560px;
            overflow: hidden;
        }
        .card-head {
            background: var(--accent);
            padding: 18px 24px;
        }
        .card-head h2 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--white);
        }
        .card-body { padding: 24px; display: flex; flex-direction: column; gap: 16px; }

        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label {
            font-size: 11px; font-weight: 700;
            letter-spacing: .07em; text-transform: uppercase;
            color: var(--muted);
        }
        .field textarea {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            resize: vertical;
            min-height: 140px;
            outline: none;
            transition: border-color .2s;
            line-height: 1.6;
        }
        .field textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,122,59,.1);
        }

        .card-footer {
            padding: 0 24px 24px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn-cancel {
            padding: 10px 20px; border-radius: 10px;
            border: 1.5px solid var(--border); background: var(--white);
            color: var(--muted); font-family: 'DM Sans', sans-serif;
            font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background .2s;
        }
        .btn-cancel:hover { background: var(--bg); }
        .btn-submit {
            padding: 10px 22px; border-radius: 10px;
            border: none; background: var(--accent);
            color: var(--white); font-family: 'DM Sans', sans-serif;
            font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background .2s;
        }
        .btn-submit:hover { background: #1f5e2c; }
    </style>
</head>
<body>

    <div class="page-header">
        <button class="back-btn" onclick="history.back()">&#8592;</button>
        <h1>🔔 Tạo thông báo</h1>
    </div>

    <div class="card">
        <div class="card-head">
            <h2>Thông báo mới</h2>
        </div>
        <form method="POST" action="{{ route('admin.create_notification') }}">
            @csrf
            <div class="card-body">
                <div class="field">
                    <label>Nội dung thông báo</label>
                    <textarea name="contentNotification" placeholder="Nhập nội dung thông báo..."></textarea>
                </div>
            </div>
            <div class="card-footer">
                <button type="button" class="btn-cancel" onclick="history.back()">Hủy</button>
                <button type="submit" class="btn-submit">📢 Gửi thông báo</button>
            </div>
        </form>
    </div>

</body>
</html>