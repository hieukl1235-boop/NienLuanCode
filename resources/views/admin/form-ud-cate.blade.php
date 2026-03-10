<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm danh mục</title>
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
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 8px 36px rgba(42,122,59,.1);
            overflow: hidden;
        }

        .card-header {
            background: var(--accent);
            padding: 22px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .back-btn {
            width: 34px; height: 34px;
            border-radius: 8px;
            border: 1.5px solid rgba(255,255,255,.35);
            background: transparent;
            color: var(--white);
            font-size: 17px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
            flex-shrink: 0;
        }
        .back-btn:hover { background: rgba(255,255,255,.15); }
        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--white);
        }

        .card-body {
            padding: 28px;
        }

        .field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 20px; }

        label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            color: var(--dark);
            background: var(--white);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        input[type="text"]:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,122,59,.1);
        }
        input[type="text"]::placeholder { color: #b0c4b4; }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .25s;
            letter-spacing: .02em;
        }
        .btn-submit:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(42,122,59,.3);
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <button type="button" class="back-btn" onclick="history.back()">&#8592;</button>
        <h2>🗂️ Thêm danh mục</h2>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('admin.post_update_category', $category->id) }}">
            @csrf
            <div class="field">
                <label for="name">Tên danh mục</label>
                <input type="text" id="name" name="name" value="{{$category->name}}" placeholder="Nhập tên danh mục..." required >
            </div>
            <button type="submit" class="btn-submit">💾 Lưu danh mục</button>
        </form>
    </div>
</div>

</body>
</html>