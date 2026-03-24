<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo — Doraemon</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800;900&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue:       #00A8E8;
            --blue-dark:  #0081C8;
            --blue-deep:  #005FA3;
            --blue-pale:  #D6F2FC;
            --blue-soft:  #EBF8FF;
            --red:        #E8293A;
            --red-soft:   #FFEBEC;
            --yellow:     #FFD84D;
            --yellow-soft:#FFFBE6;
            --white:      #FFFFFF;
            --bg:         #E8F6FD;
            --text:       #0D2137;
            --muted:      #4A7A9B;
            --border:     #B8DFF2;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            padding-bottom: 60px;
        }

        /* ── BACKGROUND DECORATIONS ── */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background:
                radial-gradient(circle at 10% 20%, rgba(0,168,232,.12) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(0,129,200,.1) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(255,216,77,.06) 0%, transparent 60%);
            pointer-events: none; z-index: 0;
        }

        /* Floating circles (Doraemon-ish bubbles) */
        .bubble {
            position: fixed;
            border-radius: 50%;
            opacity: .18;
            pointer-events: none;
            animation: float-bubble linear infinite;
        }
        .bubble-1 { width:180px; height:180px; background:var(--blue); top:-40px; left:-50px; animation-duration:0s; }
        .bubble-2 { width:120px; height:120px; background:var(--red); top:60px; right:-30px; animation-duration:0s; }
        .bubble-3 { width:80px; height:80px; background:var(--yellow); bottom:120px; left:20px; animation-duration:0s; }
        .bubble-4 { width:60px; height:60px; background:var(--blue-dark); bottom:60px; right:40px; animation-duration:0s; }
        @keyframes float-bubble {
            0%,100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-18px) scale(1.05); }
        }

        /* ── HEADER ── */
        .page-header {
            position: sticky; top: 0; z-index: 100;
            background: var(--blue);
            box-shadow: 0 4px 20px rgba(0,129,200,.35);
            padding: 0 20px;
        }
        .header-inner {
            max-width: 680px; margin: 0 auto;
            display: flex; align-items: center; gap: 14px;
            height: 64px;
        }
        .back-btn {
            width: 40px; height: 40px; border-radius: 50%;
            border: 2.5px solid rgba(255,255,255,.4);
            background: rgba(255,255,255,.2);
            color: white; font-size: 18px; font-weight: 900;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s; flex-shrink: 0;
            text-decoration: none;
        }
        .back-btn:hover { background: rgba(255,255,255,.35); transform: scale(1.08); }

        /* Doraemon face in header */
        .header-doraemon {
            width: 44px; height: 44px; border-radius: 50%;
            background: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(255,255,255,.3), 0 4px 12px rgba(0,0,0,.15);
            animation: dora-wobble 2.5s ease-in-out infinite;
        }
        @keyframes dora-wobble {
            0%,100% { transform: rotate(-4deg); }
            50% { transform: rotate(4deg); }
        }

        .header-title-wrap { flex: 1; }
        .header-title {
            font-family: 'Baloo 2', cursive;
            font-size: 20px; font-weight: 900;
            color: white; line-height: 1.2;
        }
        .header-sub {
            font-size: 11px; font-weight: 700;
            color: rgba(255,255,255,.75); margin-top: 1px;
        }

        .unread-badge {
            background: var(--red);
            color: white;
            font-family: 'Baloo 2', cursive;
            font-size: 13px; font-weight: 800;
            padding: 4px 12px; border-radius: 999px;
            box-shadow: 0 3px 10px rgba(232,41,58,.4);
            flex-shrink: 0;
            animation: badge-pop .4s cubic-bezier(.34,1.56,.64,1) both;
        }
        @keyframes badge-pop {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        /* ── POCKET STRIP (Doraemon's pocket) ── */
        .pocket-strip {
            background: var(--blue);
            padding-bottom: 20px;
        }
        .pocket {
            max-width: 680px; margin: 0 auto; padding: 0 20px;
            display: flex; gap: 8px; flex-wrap: wrap;
        }
        .pocket-chip {
            background: rgba(255,255,255,.2);
            border: 1.5px solid rgba(255,255,255,.35);
            color: white; border-radius: 999px;
            padding: 6px 16px; font-size: 12px; font-weight: 800;
            cursor: pointer; transition: all .2s;
            font-family: 'Nunito', sans-serif;
        }
        .pocket-chip:hover, .pocket-chip.active {
            background: white; color: var(--blue-dark);
        }

        /* ── WAVE ── */
        .wave {
            background: var(--blue); line-height: 0;
        }
        .wave svg { display: block; width: 100%; }

        /* ── CONTENT ── */
        .content {
            max-width: 680px; margin: 0 auto;
            padding: 24px 20px;
            position: relative; z-index: 1;
        }

        /* Date group label */
        .date-label {
            font-family: 'Baloo 2', cursive;
            font-size: 13px; font-weight: 700;
            color: var(--blue-dark);
            text-transform: uppercase; letter-spacing: .08em;
            margin: 20px 0 10px;
            display: flex; align-items: center; gap: 8px;
        }
        .date-label::after {
            content: ''; flex: 1; height: 1.5px;
            background: var(--border);
        }

        /* ── NOTIFICATION CARD ── */
        .notif-item {
            background: white;
            border-radius: 20px;
            border: 2px solid var(--border);
            padding: 16px 18px;
            display: flex; gap: 14px; align-items: flex-start;
            cursor: pointer;
            transition: all .25s;
            position: relative;
            margin-bottom: 10px;
            overflow: hidden;
            animation: slide-in .35s cubic-bezier(.25,.8,.25,1) both;
        }
        @keyframes slide-in {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* stagger delays */
        .notif-item:nth-child(1)  { animation-delay: .05s; }
        .notif-item:nth-child(2)  { animation-delay: .10s; }
        .notif-item:nth-child(3)  { animation-delay: .15s; }
        .notif-item:nth-child(4)  { animation-delay: .20s; }
        .notif-item:nth-child(5)  { animation-delay: .25s; }
        .notif-item:nth-child(6)  { animation-delay: .30s; }

        .notif-item:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 12px 36px rgba(0,129,200,.16);
            border-color: var(--blue);
        }
        .notif-item:hover::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(0,168,232,.04) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Unread */
        .notif-item.unread {
            border-left: 4px solid var(--blue);
            background: linear-gradient(to right, var(--blue-soft) 0%, white 30%);
        }

        .unread-dot {
            position: absolute; top: 16px; right: 16px;
            width: 10px; height: 10px; border-radius: 50%;
            background: var(--red);
            border: 2px solid white;
            box-shadow: 0 0 0 0 rgba(232,41,58,.5);
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%   { box-shadow: 0 0 0 0 rgba(232,41,58,.5); }
            70%  { box-shadow: 0 0 0 7px rgba(232,41,58,0); }
            100% { box-shadow: 0 0 0 0 rgba(232,41,58,0); }
        }

        /* Icon box — Doraemon pocket style */
        .notif-icon {
            width: 46px; height: 46px;
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
            position: relative;
            transition: transform .2s;
        }
        .notif-item:hover .notif-icon { transform: rotate(-8deg) scale(1.1); }

        .icon-blue   { background: var(--blue-pale); }
        .icon-red    { background: var(--red-soft); }
        .icon-yellow { background: var(--yellow-soft); }

        /* Inner ring (like Doraemon's collar bell) */
        .notif-icon::after {
            content: '';
            position: absolute; inset: 3px;
            border-radius: 12px;
            border: 1.5px solid rgba(255,255,255,.7);
            pointer-events: none;
        }

        .notif-content { flex: 1; min-width: 0; }

        .notif-text {
            font-size: 14px; font-weight: 700;
            color: var(--text); line-height: 1.6;
            margin-bottom: 6px;
            padding-right: 20px;
        }
        .notif-item:not(.unread) .notif-text { font-weight: 600; color: #3A5A72; }

        .notif-time {
            font-size: 11.5px; font-weight: 700;
            color: var(--muted);
            display: inline-flex; align-items: center; gap: 4px;
        }
        .notif-time::before { content: '🕐'; font-size: 12px; }

        /* ── GADGET TAG (category pill) ── */
        .notif-tag {
            display: inline-block;
            padding: 2px 10px; border-radius: 999px;
            font-size: 10.5px; font-weight: 800; letter-spacing: .03em;
            margin-bottom: 6px;
            font-family: 'Baloo 2', cursive;
        }
        .tag-order   { background: var(--blue-pale); color: var(--blue-dark); }
        .tag-promo   { background: var(--yellow-soft); color: #7A5800; }
        .tag-system  { background: #F0F0F5; color: #555; }
        .tag-gift    { background: #FFF0F5; color: #C0396A; }

        /* ── EMPTY STATE ── */
        .empty {
            text-align: center; padding: 60px 24px;
            animation: slide-in .4s ease both;
        }
        .empty-dora {
            font-size: 72px; margin-bottom: 16px;
            animation: dora-wobble 2s ease-in-out infinite;
            display: block;
        }
        .empty h3 {
            font-family: 'Baloo 2', cursive;
            font-size: 20px; font-weight: 800;
            color: var(--blue-dark); margin-bottom: 8px;
        }
        .empty p { font-size: 14px; color: var(--muted); font-weight: 600; }

        /* ── MARK ALL READ BTN ── */
        .mark-all-wrap {
            display: flex; justify-content: flex-end;
            margin-bottom: 4px;
        }
        .mark-all-btn {
            font-family: 'Nunito', sans-serif;
            font-size: 12px; font-weight: 800;
            color: var(--blue-dark);
            background: white; border: 2px solid var(--border);
            border-radius: 999px; padding: 6px 16px;
            cursor: pointer; transition: all .2s;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .mark-all-btn:hover {
            background: var(--blue); color: white; border-color: var(--blue);
        }

        /* ── FOOTER DORAEMON ── */
        .footer-dora {
            text-align: center; padding: 32px 0 0;
            font-size: 11px; font-weight: 700; color: var(--muted);
        }
        .footer-dora span { font-size: 22px; display: block; margin-bottom: 6px; }

        @media (max-width: 480px) {
            .header-title { font-size: 17px; }
            .notif-text { font-size: 13px; }
        }
    </style>
</head>
<body>

    <!-- Floating bubbles -->
    <div class="bubble bubble-1"></div>
    <div class="bubble bubble-2"></div>
    <div class="bubble bubble-3"></div>
    <div class="bubble bubble-4"></div>

    <!-- Header -->
    <div class="page-header">
        <div class="header-inner">
            <a href="javascript:history.back()" class="back-btn">&#8592;</a>
            <div class="header-doraemon">🤖</div>
            <div class="header-title-wrap">
                <div class="header-title">Thông báo</div>
            </div>
            <span class="unread-badge">{{ $unreadCount }} mới</span>
        </div>
    </div>

    <!-- Filter chips (pocket gadgets) -->


    <!-- Wave -->
    <div class="wave">
        <svg viewBox="0 0 1440 40" preserveAspectRatio="none" height="40" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,20 C360,40 1080,0 1440,20 L1440,0 L0,0 Z" fill="#00A8E8"/>
        </svg>
    </div>

    <!-- Content -->
    <div class="content">

        @if($notifications->isEmpty())
            <div class="empty">
                <span class="empty-dora">🤖</span>
                <h3>Chưa có thông báo nào!</h3>
              
            </div>
        @else
            <div class="mark-all-wrap">
                <button class="mark-all-btn">✅ Đánh dấu đã đọc tất cả</button>
            </div>

            <div class="date-label">Hôm nay</div>

            @foreach($notifications as $n)
                <div class="notif-item unread">
                    <div class="unread-dot"></div>

                    {{-- Icon: you can swap class based on $n->type --}}
                   

                    <div class="notif-content">
                        {{-- Tag: swap based on $n->type --}}
                        <div class="notif-tag tag-order">Đơn hàng</div>
                        <div class="notif-text">{{ $n->content }}</div>
                        <div class="notif-time">{{ $n->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        @endif

        
    </div>

    <script>
        // Filter chips toggle
        document.querySelectorAll('.pocket-chip').forEach(chip => {
            chip.addEventListener('click', () => {
                document.querySelectorAll('.pocket-chip').forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
            });
        });

        // Mark all read
        document.querySelector('.mark-all-btn')?.addEventListener('click', () => {
            document.querySelectorAll('.notif-item.unread').forEach(item => {
                item.classList.remove('unread');
                item.querySelector('.unread-dot')?.remove();
            });
            document.querySelector('.unread-badge').textContent = '0 mới';
        });
    </script>
</body>
</html>