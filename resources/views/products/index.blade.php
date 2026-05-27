<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HuuHieu Shop 🔵</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap"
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
            --blue: #00A8E8;
            --blue-dark: #0081C8;
            --blue-deep: #005FA3;
            --blue-soft: #D6F1FC;
            --blue-pale: #EBF8FF;
            --red: #E8293A;
            --red-soft: #FDECED;
            --yellow: #FFD84D;
            --yellow-soft: #FFFBE6;
            --white: #FFFFFF;
            --bg: #F0FAFF;
            --text: #0A2540;
            --muted: #5A7A95;
            --border: #C8E9F8;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: var(--blue-dark);
            padding: 8px 0;
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 32px;
            font-size: 12px;
            font-weight: 700;
            color: white;
            letter-spacing: .04em;
        }

        .topbar-inner span { display: flex; align-items: center; gap: 6px; }
        .topbar-divider { color: rgba(255,255,255,.3); }

        /* ── HEADER ── */
        header {
            background: var(--blue);
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 4px 20px rgba(0,129,200,.35);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            gap: 14px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-mark {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 0 0 3px rgba(255,255,255,.4);
        }

        .logo-text { font-size: 20px; font-weight: 900; color: white; letter-spacing: -.01em; }
        .logo-text em { font-style: normal; color: var(--yellow); }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2px;
            flex-shrink: 0;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 700;
            color: rgba(255,255,255,.85);
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 10px;
            transition: all .2s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,.2);
            color: white;
        }

        /* ── SEARCH BAR ── */
        .nav-search {
            flex: 1;
            max-width: 340px;
            position: relative;
        }

        .nav-search form {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,.18);
            border: 2px solid rgba(255,255,255,.35);
            border-radius: 999px;
            overflow: hidden;
            transition: all .25s;
        }

        .nav-search form:focus-within {
            background: rgba(255,255,255,.28);
            border-color: rgba(255,255,255,.7);
            box-shadow: 0 4px 18px rgba(0,0,0,.12);
        }

        .nav-search input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            padding: 9px 6px 9px 16px;
            font-family: 'Nunito', sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: white;
            min-width: 0;
        }

        .nav-search input::placeholder {
            color: rgba(255,255,255,.65);
            font-weight: 600;
        }

        .nav-search button {
            width: 38px;
            height: 38px;
            border: none;
            background: rgba(255,255,255,.2);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0 999px 999px 0;
            transition: background .2s;
            flex-shrink: 0;
            margin: 2px 2px 2px 0;
            border-radius: 999px;
        }

        .nav-search button:hover {
            background: rgba(255,255,255,.35);
        }

        .nav-search button svg {
            width: 16px;
            height: 16px;
            stroke: white;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── NAV RIGHT ── */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 999px;
            font-family: 'Nunito', sans-serif;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
            border: none;
        }

        .nav-btn-ghost {
            background: rgba(255,255,255,.2);
            color: white;
            border: 2px solid rgba(255,255,255,.4);
        }

        .nav-btn-ghost:hover { background: rgba(255,255,255,.3); }

        .nav-btn-white {
            background: white;
            color: var(--blue-dark);
            box-shadow: 0 4px 14px rgba(0,0,0,.15);
        }

        .nav-btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,.2);
        }

        .cart-badge {
            background: var(--red);
            color: white;
            font-size: 10px;
            font-weight: 900;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        /* ── ICON BUTTONS ── */
        .nav-icon-btn {
            position: relative;
            width: 42px; height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            border: 2px solid rgba(255,255,255,.35);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; text-decoration: none;
            transition: all .2s;
            flex-shrink: 0;
        }

        .nav-icon-btn:hover {
            background: rgba(255,255,255,.35);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,.15);
        }

        .nav-icon-btn svg {
            width: 20px; height: 20px;
            fill: none; stroke: white;
            stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
        }

        .nav-icon-dot {
            position: absolute; top: 6px; right: 6px;
            width: 9px; height: 9px; border-radius: 50%;
            background: var(--red);
            border: 2px solid var(--blue);
            animation: ping-dot 2s ease-in-out infinite;
        }

        @keyframes ping-dot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.25); opacity: .8; }
        }

        /* ── NOTIFICATION DROPDOWN ── */
        .notif-wrap { position: relative; }

        .notif-dropdown {
            display: none;
            position: absolute; top: calc(100% + 14px); right: 0;
            width: 320px;
            background: white;
            border-radius: 20px;
            border: 2px solid var(--border);
            box-shadow: 0 16px 48px rgba(0,64,120,.18);
            overflow: hidden;
            z-index: 300;
            animation: drop-in .2s ease;
        }

        .notif-wrap:hover .notif-dropdown,
        .notif-wrap:focus-within .notif-dropdown { display: block; }

        @keyframes drop-in {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .notif-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 18px 12px;
            border-bottom: 1.5px solid var(--border);
        }

        .notif-header span { font-size: 14px; font-weight: 900; color: var(--text); }
        .notif-header a { font-size: 12px; font-weight: 700; color: var(--blue-dark); text-decoration: none; }
        .notif-header a:hover { text-decoration: underline; }

        .notif-list { max-height: 280px; overflow-y: auto; }

        .notif-item {
            display: flex; gap: 12px;
            padding: 13px 18px;
            border-bottom: 1px solid var(--border);
            transition: background .15s; cursor: pointer;
        }

        .notif-item:last-child { border-bottom: none; }
        .notif-item:hover { background: var(--blue-pale); }
        .notif-item.unread { background: var(--blue-soft); }
        .notif-item.unread:hover { background: #c2e8f8; }

        .notif-icon {
            width: 38px; height: 38px; border-radius: 12px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; background: var(--blue-pale);
        }

        .notif-text p { font-size: 13px; font-weight: 700; color: var(--text); margin-bottom: 3px; line-height: 1.35; }
        .notif-text span { font-size: 11px; color: var(--muted); font-weight: 600; }

        .notif-footer {
            padding: 12px 18px;
            text-align: center;
            border-top: 1.5px solid var(--border);
        }

        .notif-footer a {
            font-size: 13px; font-weight: 800; color: var(--blue-dark); text-decoration: none;
        }

        .notif-footer a:hover { text-decoration: underline; }

        /* ── CHAT BUBBLE ── */
        .chat-bubble {
            position: fixed; bottom: 28px; right: 28px;
            z-index: 400;
            display: flex; flex-direction: column; align-items: flex-end;
            gap: 14px;
        }

        .chat-popup {
            display: none;
            width: 300px;
            background: white;
            border-radius: 20px;
            border: 2px solid var(--border);
            box-shadow: 0 16px 48px rgba(0,64,120,.2);
            overflow: hidden;
            animation: pop-up .25s cubic-bezier(.34,1.56,.64,1);
            transform-origin: bottom right;
        }

        .chat-popup.open { display: block; }

        @keyframes pop-up {
            from { opacity: 0; transform: scale(.85); }
            to   { opacity: 1; transform: scale(1); }
        }

        .chat-popup-header {
            background: var(--blue);
            padding: 14px 16px;
            display: flex; align-items: center; justify-content: space-between;
        }

        .chat-popup-header-left { display: flex; align-items: center; gap: 10px; }

        .chat-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 0 2px rgba(255,255,255,.4);
        }

        .chat-popup-header h4 { font-size: 14px; font-weight: 900; color: white; }
        .chat-popup-header p { font-size: 11px; color: rgba(255,255,255,.75); font-weight: 600; }

        .chat-close-btn {
            background: rgba(255,255,255,.2); border: none; cursor: pointer;
            width: 28px; height: 28px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 16px; line-height: 1;
            transition: background .15s;
        }

        .chat-close-btn:hover { background: rgba(255,255,255,.35); }

        .chat-messages {
            padding: 14px 14px 0;
            height: 160px; overflow-y: auto;
            display: flex; flex-direction: column; gap: 10px;
        }

        .msg-bot { display: flex; gap: 8px; align-items: flex-end; }

        .msg-bot-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: var(--blue-soft); flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px;
        }

        .msg-bubble {
            background: var(--blue-pale);
            border: 1.5px solid var(--border);
            border-radius: 14px 14px 14px 4px;
            padding: 9px 13px;
            font-size: 13px; font-weight: 600; color: var(--text);
            line-height: 1.45; max-width: 200px;
        }

        .msg-user { display: flex; justify-content: flex-end; }

        .msg-user .msg-bubble {
            background: var(--blue); color: white; border-color: var(--blue-dark);
            border-radius: 14px 14px 4px 14px;
        }

        .chat-input-wrap {
            padding: 12px 14px;
            display: flex; gap: 8px;
            border-top: 1.5px solid var(--border);
            margin-top: 14px;
        }

        .chat-input {
            flex: 1; border: 2px solid var(--border); border-radius: 12px;
            padding: 9px 12px; font-family: 'Nunito', sans-serif;
            font-size: 13px; font-weight: 600; color: var(--text);
            outline: none; transition: border-color .2s;
        }

        .chat-input:focus { border-color: var(--blue); }

        .chat-send-btn {
            width: 38px; height: 38px; border-radius: 12px; flex-shrink: 0;
            background: var(--blue); border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all .2s;
        }

        .chat-send-btn:hover { background: var(--blue-dark); transform: scale(1.08); }

        .chat-send-btn svg {
            width: 16px; height: 16px; fill: none;
            stroke: white; stroke-width: 2.2;
            stroke-linecap: round; stroke-linejoin: round;
        }

        .chat-trigger-btn {
            width: 56px; height: 56px; border-radius: 50%;
            background: var(--blue);
            border: 3px solid white;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 28px rgba(0,129,200,.45);
            transition: all .25s;
            position: relative;
        }

        .chat-trigger-btn:hover { background: var(--blue-dark); transform: scale(1.1); }

        .chat-trigger-btn svg {
            width: 26px; height: 26px; fill: none;
            stroke: white; stroke-width: 2.2;
            stroke-linecap: round; stroke-linejoin: round;
        }

        .chat-trigger-dot {
            position: absolute; top: 2px; right: 2px;
            width: 12px; height: 12px; border-radius: 50%;
            background: var(--yellow); border: 2px solid white;
            animation: ping-dot 2s ease-in-out infinite;
        }

        /* ── HERO ── */
        .hero {
            background: var(--blue);
            padding: 70px 0 0;
            overflow: hidden;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(255,255,255,.08) 0%, transparent 60%);
            pointer-events: none;
        }

        .hero-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            pointer-events: none;
        }

        .hero-circle-1 { width: 320px; height: 320px; top: -80px; right: -60px; }
        .hero-circle-2 { width: 180px; height: 180px; bottom: 40px; left: -40px; }
        .hero-circle-3 { width: 80px; height: 80px; top: 60px; right: 260px; background: rgba(255,255,255,.1); }

        .hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: end;
            position: relative;
            z-index: 1;
        }

        .hero-left { padding-bottom: 60px; }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.2);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255,255,255,.4);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 12px; font-weight: 800; color: white;
            margin-bottom: 22px; letter-spacing: .03em;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 900; line-height: 1.15;
            color: white; margin-bottom: 18px; letter-spacing: -.02em;
        }

        .hero h1 .yellow { color: var(--yellow); }

        .hero-desc {
            font-size: 16px; color: rgba(255,255,255,.8);
            line-height: 1.75; max-width: 440px;
            margin-bottom: 36px; font-weight: 500;
        }

        .hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }

        .btn-hero-main {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 30px; border-radius: 999px;
            background: var(--yellow); color: var(--text);
            font-family: 'Nunito', sans-serif; font-size: 15px; font-weight: 900;
            text-decoration: none; border: none; cursor: pointer;
            box-shadow: 0 6px 24px rgba(255,216,77,.5);
            transition: all .25s;
        }

        .btn-hero-main:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(255,216,77,.6); }

        .btn-hero-sec {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 14px 30px; border-radius: 999px;
            background: rgba(255,255,255,.15); color: white;
            font-family: 'Nunito', sans-serif; font-size: 15px; font-weight: 800;
            text-decoration: none; border: 2px solid rgba(255,255,255,.4);
            transition: all .25s;
        }

        .btn-hero-sec:hover { background: rgba(255,255,255,.25); }

        .hero-right {
            display: flex; flex-direction: column;
            align-items: center; justify-content: flex-end;
            padding-bottom: 0; gap: 0;
        }

        .hero-cards-wrap {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 12px; width: 100%; padding-bottom: 0;
        }

        .hero-card {
            background: white; border-radius: 20px;
            padding: 22px 18px; text-align: center;
            box-shadow: 0 8px 32px rgba(0,64,120,.2);
            transition: transform .25s;
        }

        .hero-card:hover { transform: translateY(-6px); }
        .hero-card:nth-child(2) { margin-top: 24px; }
        .hero-card:nth-child(4) { margin-top: 24px; }
        .hero-card-icon { font-size: 30px; margin-bottom: 8px; }
        .hero-card-num { font-size: 24px; font-weight: 900; color: var(--blue-dark); line-height: 1; }
        .hero-card-label { font-size: 12px; color: var(--muted); font-weight: 700; margin-top: 4px; }

        /* ── WAVE ── */
        .wave-divider { display: block; width: 100%; background: var(--blue); line-height: 0; }
        .wave-divider svg { display: block; width: 100%; }

        /* ── SECTION ── */
        .section { padding: 60px 0; }

        .section-head {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 32px;
        }

        .section-kicker {
            font-size: 11px; font-weight: 800; letter-spacing: .14em;
            text-transform: uppercase; color: var(--blue); margin-bottom: 6px;
        }

        .section-title { font-size: 26px; font-weight: 900; color: var(--text); }

        .see-all {
            font-size: 13px; font-weight: 800; color: var(--blue-dark);
            text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
            padding: 8px 18px; border-radius: 999px;
            border: 2px solid var(--border); background: white;
            transition: all .2s;
        }

        .see-all:hover { border-color: var(--blue); background: var(--blue-soft); }

        /* ── CATEGORIES ── */
        .cat-section { background: white; border-top: 2px solid var(--border); }

        .cat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 14px;
        }

        .cat-card {
            border-radius: 18px; padding: 24px 16px;
            text-align: center; cursor: pointer;
            border: 2px solid var(--border); background: var(--bg);
            transition: all .25s;
        }

        .cat-card:hover {
            background: var(--blue); border-color: var(--blue);
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0,168,232,.3);
        }

        .cat-card:hover .cat-num { background: rgba(255,255,255,.25); color: white; }
        .cat-card:hover h3 { color: white; }

        .cat-num {
            width: 34px; height: 34px; border-radius: 10px;
            background: var(--blue-soft); color: var(--blue-dark);
            font-size: 12px; font-weight: 900;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px; transition: all .25s;
        }

        .cat-card h3 { font-size: 14px; font-weight: 800; color: var(--text); transition: color .25s; }

        /* ── PRODUCTS ── */
        .products-section { background: var(--bg); }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 18px;
        }

        .product-card {
            background: white; border-radius: 20px;
            border: 2px solid var(--border); overflow: hidden;
            transition: all .25s; cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,129,200,.18);
            border-color: var(--blue);
        }

        .product-img { aspect-ratio: 4/3; overflow: hidden; background: var(--blue-pale); position: relative; }

        .product-img img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform .4s ease;
        }

        .product-card:hover .product-img img { transform: scale(1.06); }

        .sale-pill {
            position: absolute; top: 12px; left: 12px;
            background: var(--red); color: white;
            font-size: 11px; font-weight: 900;
            padding: 4px 12px; border-radius: 999px;
            box-shadow: 0 3px 10px rgba(232,41,58,.4);
        }

        .product-body { padding: 16px 18px 20px; }

        .product-name { font-size: 14.5px; font-weight: 800; margin-bottom: 14px; line-height: 1.35; }

        .product-name a { text-decoration: none; color: var(--text); transition: color .15s; }
        .product-name a:hover { color: var(--blue-dark); }

        .product-footer { display: flex; align-items: center; justify-content: space-between; gap: 8px; }

        .price-now { font-size: 20px; font-weight: 900; color: var(--blue-dark); line-height: 1; }
        .price-now::after { content: 'đ'; font-size: 13px; font-weight: 700; }
        .price-old { font-size: 12px; color: #bbb; text-decoration: line-through; margin-top: 3px; }
        .price-old::after { content: 'đ'; font-size: 10px; }

        .add-btn {
            width: 44px; height: 44px; border-radius: 14px; border: none;
            background: var(--blue); color: white;
            font-size: 22px; font-weight: 900; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 14px rgba(0,168,232,.4);
            transition: all .2s; flex-shrink: 0;
        }

        .add-btn:hover { background: var(--blue-dark); transform: scale(1.12); }

        .save-label { font-size: 11px; font-weight: 800; color: var(--red); margin-top: 8px; }

        /* ── FEATURES ── */
        .feat-section { background: var(--blue-dark); padding: 0; }

        .feat-grid { display: grid; grid-template-columns: repeat(3, 1fr); }

        .feat-item {
            padding: 44px 32px;
            border-right: 1px solid rgba(255,255,255,.1);
            text-align: center; transition: background .2s;
        }

        .feat-item:last-child { border-right: none; }
        .feat-item:hover { background: rgba(255,255,255,.05); }

        .feat-icon-box {
            width: 60px; height: 60px; border-radius: 18px;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; margin: 0 auto 18px;
        }

        .feat-item h4 { font-size: 16px; font-weight: 900; color: white; margin-bottom: 8px; }
        .feat-item p { font-size: 13px; color: rgba(255,255,255,.6); font-weight: 500; line-height: 1.6; }

        /* ── ABOUT ── */
        .about-section { background: white; }

        .about-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }

        .about-left h2 { font-size: 32px; font-weight: 900; line-height: 1.2; margin-bottom: 16px; }
        .about-left h2 .blue { color: var(--blue); }
        .about-left p { font-size: 15px; color: var(--muted); line-height: 1.8; font-weight: 500; margin-bottom: 12px; }

        .about-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 28px; }

        .stat-box {
            background: var(--bg); border: 2px solid var(--border);
            border-radius: 16px; padding: 18px 20px; text-align: center;
            transition: all .2s;
        }

        .stat-box:hover { border-color: var(--blue); background: var(--blue-pale); }
        .stat-num { font-size: 28px; font-weight: 900; color: var(--blue-dark); line-height: 1; }
        .stat-lbl { font-size: 12px; color: var(--muted); font-weight: 700; margin-top: 4px; }

        .feat-list { display: flex; flex-direction: column; gap: 12px; }

        .feat-row {
            display: flex; align-items: center; gap: 16px;
            padding: 18px 20px; border-radius: 16px;
            border: 2px solid var(--border); background: var(--bg);
            transition: all .2s;
        }

        .feat-row:hover { border-color: var(--blue); background: var(--blue-pale); transform: translateX(4px); }

        .feat-row-icon {
            width: 46px; height: 46px; border-radius: 14px;
            background: var(--blue-soft); color: var(--blue-dark);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }

        .feat-row h4 { font-size: 14.5px; font-weight: 800; margin-bottom: 3px; }
        .feat-row p { font-size: 13px; color: var(--muted); font-weight: 500; }

        /* ── FOOTER ── */
        footer { background: var(--text); color: rgba(255,255,255,.6); padding: 56px 0 0; }

        .footer-grid {
            display: grid; grid-template-columns: 2fr 1fr 1fr;
            gap: 48px; padding-bottom: 48px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .footer-brand-name { font-size: 20px; font-weight: 900; color: white; margin-bottom: 4px; }
        .footer-brand-name em { font-style: normal; color: var(--yellow); }
        .footer-desc { font-size: 13.5px; line-height: 1.75; margin-top: 12px; }

        .footer-col h5 {
            font-size: 11px; font-weight: 800; letter-spacing: .14em;
            text-transform: uppercase; color: var(--blue); margin-bottom: 16px;
        }

        .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 9px; }
        .footer-col a { font-size: 13.5px; color: rgba(255,255,255,.5); text-decoration: none; transition: color .15s; }
        .footer-col a:hover { color: white; }
        .footer-col p { font-size: 13.5px; line-height: 2; }
        .footer-bottom { text-align: center; padding: 18px 0; font-size: 12px; color: rgba(255,255,255,.25); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .hero-inner { grid-template-columns: 1fr; }
            .hero-right { display: none; }
            .about-inner { grid-template-columns: 1fr; gap: 36px; }
            .feat-grid { grid-template-columns: 1fr; }
            .feat-item { border-right: none; border-bottom: 1px solid rgba(255,255,255,.1); }
            .nav-search { max-width: 200px; }
        }

        @media (max-width: 680px) {
            .nav-links { display: none; }
            .nav-search { display: none; }
            .container { padding: 0 16px; }
            .hero h1 { font-size: 32px; }
            .product-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .cat-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr; gap: 28px; }
            .topbar-inner { gap: 12px; font-size: 11px; }
            .chat-bubble { bottom: 18px; right: 18px; }
        }
    </style>
</head>

<body>

    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div class="topbar-inner">
                <span>🚀 Miễn phí ship đơn từ 200k</span>
                <span class="topbar-divider">|</span>
                <span>✅ Hàng chính hãng 100%</span>
                <span class="topbar-divider">|</span>
                <span>📞 Hotline: 0123456789</span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container">
            <nav class="nav">
                <a href="#" class="logo">
                    <div class="logo-mark">📚</div>
                    <span class="logo-text">Huu<em>Hieu</em></span>
                </a>

                <ul class="nav-links">
                    <li><a href="#home">Trang chủ</a></li>
                    <li><a href="#products">Sản phẩm</a></li>
                    <li><a href="#about">Về chúng tôi</a></li>
                    <li><a href="#contact">Liên hệ</a></li>
                </ul>

                {{-- ── SEARCH BAR ── --}}
                <div class="nav-search">
                    <form action="{{ route('search') }}" method="GET">
                        <input
                            type="text"
                            name="q"
                            placeholder="🔍 Tìm sản phẩm..."
                            value="{{ request('q') }}"
                            autocomplete="off"
                        >
                        <button type="submit">
                            <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </button>
                    </form>
                </div>

                <div class="nav-right">

                    {{-- ── NOTIFICATION ICON ── --}}
                    <div class="notif-wrap" tabindex="0">
                        <button class="nav-icon-btn" title="Thông báo" aria-label="Thông báo">
                            <svg viewBox="0 0 24 24">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <span class="nav-icon-dot"></span>
                        </button>
                        <div class="notif-dropdown">
                            {{-- <div class="notif-header">
                                <span>🔔 Thông báo</span>
                                <a href="#">Đánh dấu đã đọc</a>
                            </div>
                            <div class="notif-list">
                                <div class="notif-item unread">
                                    <div class="notif-icon">🎉</div>
                                    <div class="notif-text">
                                        <p>Đơn hàng #1042 đã được giao thành công!</p>
                                        <span>5 phút trước</span>
                                    </div>
                                </div>
                                <div class="notif-item unread">
                                    <div class="notif-icon">🏷️</div>
                                    <div class="notif-text">
                                        <p>Flash sale 50% — chỉ còn 2 giờ nữa!</p>
                                        <span>30 phút trước</span>
                                    </div>
                                </div>
                                <div class="notif-item">
                                    <div class="notif-icon">📦</div>
                                    <div class="notif-text">
                                        <p>Đơn hàng #1039 đang trên đường giao.</p>
                                        <span>2 giờ trước</span>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="notif-footer">
                                <a href="{{ route('user.notifications') }}">Xem tất cả thông báo →</a>
                            </div>
                        </div>
                    </div>

                    @guest
                        <a href="{{ route('login') }}" class="nav-btn nav-btn-ghost">👤 Đăng nhập</a>
                        <a href="{{ route('login') }}" class="nav-btn nav-btn-white">🛒 <span class="cart-badge">0</span></a>
                    @endguest

                    @auth
                        <a href="{{ route('user.profile') }}" class="nav-btn nav-btn-ghost">👤 Tài khoản</a>
                        <form method="POST" action="{{ route('user.logout') }}" novalidate>
                            @csrf
                            <button class="nav-btn nav-btn-ghost">Đăng xuất</button>
                        </form>
                        <a href="{{ route('cart') }}" class="nav-btn nav-btn-white">🛒 <span class="cart-badge">0</span></a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero" id="home">
        <div class="hero-circle hero-circle-1"></div>
        <div class="hero-circle hero-circle-2"></div>
        <div class="hero-circle hero-circle-3"></div>
        <div class="container">
            <div class="hero-inner">
                <div class="hero-left">
                    <div class="hero-tag">🔵 Bộ sưu tập mới nhất 2026</div>
                    <h1>Văn Phòng Phẩm<br>Chất Lượng <span class="yellow">Số 1</span><br>Cần Thơ! 🎒</h1>
                    <p class="hero-desc">Hàng ngàn sản phẩm xịn xò, giá siêu hợp lý — dành cho học sinh, sinh viên và
                        dân công sở yêu thích văn phòng phẩm!</p>
                    <div class="hero-btns">
                        <a href="#products" class="btn-hero-main">🛍️ Mua sắm ngay</a>
                        <a href="#categories" class="btn-hero-sec">📂 Xem danh mục</a>
                    </div>
                </div>
                <div class="hero-right">
                    <div class="hero-cards-wrap">
                        <div class="hero-card">
                            <div class="hero-card-icon">🛒</div>
                            <div class="hero-card-num">2k+</div>
                            <div class="hero-card-label">Sản phẩm</div>
                        </div>
                        <div class="hero-card">
                            <div class="hero-card-icon">⭐</div>
                            <div class="hero-card-num">98%</div>
                            <div class="hero-card-label">Hài lòng</div>
                        </div>
                        <div class="hero-card">
                            <div class="hero-card-icon">🚀</div>
                            <div class="hero-card-num">24h</div>
                            <div class="hero-card-label">Giao hàng</div>
                        </div>
                        <div class="hero-card">
                            <div class="hero-card-icon">🏆</div>
                            <div class="hero-card-num">10+</div>
                            <div class="hero-card-label">Năm KN</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Wave -->
    <div class="wave-divider">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none" height="60" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,30 C360,60 1080,0 1440,30 L1440,0 L0,0 Z" fill="#00A8E8" />
        </svg>
    </div>

    <!-- Categories -->
    <section class="section cat-section" id="categories">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="section-kicker">📂 Danh mục</p>
                    <h2 class="section-title">Tìm theo loại sản phẩm</h2>
                </div>
            </div>
            <div class="cat-grid">
                <div class="cat-card">
                    <div class="cat-num">{{ 0 }}</div>
                    <h3><a href="{{ route('home') }}"> Tất cả </a></h3>
                </div>
                @foreach($categories as $i => $c)
                    <div class="cat-card">
                        <div class="cat-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <h3><a href="{{ route('category', $c->id) }}">{{ $c->name }}</a></h3>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Products -->
    <section class="section products-section" id="products">
        <div class="container">
            <div class="section-head">
                <div>
                    <p class="section-kicker">🔥 Nổi bật</p>
                    <h2 class="section-title">Sản phẩm hot nhất</h2>
                </div>
                <a href="#" class="see-all">Xem tất cả →</a>
            </div>
            <div class="product-grid">
                @foreach($products as $p)
                    @foreach($p->productImages as $img)
                        <div class="product-card">
                            <div class="product-img">
                                @if($p->price->discount != 0)
                                    <div class="sale-pill">-{{ $p->price->discount }}% OFF</div>
                                @endif
                                <img src="{{ asset('storage/images/products/' . $img->image_url) }}" alt="{{ $p->name }}">
                            </div>
                    @endforeach
                            <div class="product-body">
                                <p class="product-name">
                                    <a href="{{ route('product.detail', $p->id) }}">{{ $p->name }}</a>
                                </p>
                                <div class="product-footer">
                                    <div class="prices">
                                        <div class="price-now">{{ number_format($p->price->final) }}</div>
                                        <div class="price-old">{{ number_format($p->price->original) }}</div>
                                    </div>
                                    <a href="{{ route('cart_item', $p->id) }}">
                                        <button class="add-btn" title="Thêm vào giỏ">+</button>
                                    </a>
                                </div>
                                @if($p->price->discount != 0)
                                    <div class="save-label">🏷️ Tiết kiệm {{ number_format($p->price->original - $p->price->final) }}đ</div>
                                @endif
                            </div>
                        </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="feat-section">
        <div class="container" style="padding:0 24px">
            <div class="feat-grid">
                <div class="feat-item">
                    <div class="feat-icon-box">✅</div>
                    <h4>Chính hãng 100%</h4>
                    <p>Nhập trực tiếp từ nhà sản xuất, không hàng nhái, không lo lừa đảo.</p>
                </div>
                <div class="feat-item">
                    <div class="feat-icon-box">🚀</div>
                    <h4>Giao hàng siêu tốc</h4>
                    <p>Miễn phí ship đơn từ 200k, giao trong ngày tại Cần Thơ.</p>
                </div>
                <div class="feat-item">
                    <div class="feat-icon-box">💛</div>
                    <h4>Giá tốt nhất</h4>
                    <p>Cam kết giá rẻ nhất — hoàn tiền nếu tìm được nơi rẻ hơn!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section class="section about-section" id="about">
        <div class="container">
            <div class="about-inner">
                <div class="about-left">
                    <h2>10 năm đồng hành —<br><span class="blue">uy tín</span> từ con người<br>đến sản phẩm 🤝</h2>
                    <p>HuuHieu Shop là cửa hàng văn phòng phẩm uy tín tại Ninh Kiều, Cần Thơ. Chúng tôi cung cấp đầy đủ từ bút, vở, dụng cụ học tập đến thiết bị văn phòng cao cấp.</p>
                    <p>Đội ngũ nhân viên nhiệt tình luôn sẵn sàng tư vấn và hỗ trợ bạn 24/7!</p>
                    <div class="about-stats">
                        <div class="stat-box"><div class="stat-num">10+</div><div class="stat-lbl">Năm kinh nghiệm</div></div>
                        <div class="stat-box"><div class="stat-num">2k+</div><div class="stat-lbl">Sản phẩm</div></div>
                        <div class="stat-box"><div class="stat-num">5k+</div><div class="stat-lbl">Khách hàng</div></div>
                        <div class="stat-box"><div class="stat-num">98%</div><div class="stat-lbl">Hài lòng</div></div>
                    </div>
                </div>
                <div class="about-right">
                    <div class="feat-list">
                        <div class="feat-row">
                            <div class="feat-row-icon">✅</div>
                            <div><h4>Chất lượng đảm bảo</h4><p>Hàng chính hãng, kiểm duyệt kỹ trước khi ship</p></div>
                        </div>
                        <div class="feat-row">
                            <div class="feat-row-icon">🚚</div>
                            <div><h4>Giao hàng nhanh chóng</h4><p>Miễn phí với đơn hàng từ 200.000đ</p></div>
                        </div>
                        <div class="feat-row">
                            <div class="feat-row-icon">💰</div>
                            <div><h4>Giá cả cạnh tranh</h4><p>Luôn có nhiều ưu đãi và khuyến mãi hấp dẫn</p></div>
                        </div>
                        <div class="feat-row">
                            <div class="feat-row-icon">🔄</div>
                            <div><h4>Đổi trả dễ dàng</h4><p>Hỗ trợ đổi trả trong 7 ngày không cần lý do</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand-name">Huu<em>Hieu</em> Shop 📚</div>
                    <p class="footer-desc">Địa chỉ tin cậy cho mọi nhu cầu văn phòng phẩm tại Cần Thơ và toàn quốc.</p>
                </div>
                <div class="footer-col">
                    <h5>Điều hướng</h5>
                    <ul>
                        <li><a href="#home">Trang chủ</a></li>
                        <li><a href="#products">Sản phẩm</a></li>
                        <li><a href="#categories">Danh mục</a></li>
                        <li><a href="#about">Về chúng tôi</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Liên hệ</h5>
                    <p>📞 Hotline: 1900-xxxx</p>
                    <p>✉️ hieukl1235@gmail.com</p>
                    <p>📍 Ninh Kiều, Cần Thơ</p>
                    <p>🕐 8:00 – 20:00 hàng ngày</p>
                </div>
            </div>
            <div class="footer-bottom">© 2026 HuuHieu Shop 📚 — Made with 💙 tại Cần Thơ</div>
        </div>
    </footer>

    {{-- ── CHAT BUBBLE ── --}}
    <a href="http://127.0.0.1:7860/" class="chat-trigger-btn" id="chatTriggerBtn">
    <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    <span class="chat-trigger-dot"></span>
</a>

    <script src="script.js"></script>
</body>

</html>