@extends('layouts.app')

@section('title', 'Jelajahi Resep — RacikUsaha')

@push('styles')
    <style>
        /* ── HERO MISSION CONTROL ── */
        .hero {
            position: relative;
        }

        .hero-orb-1, .hero-orb-2 {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }
        .hero-orb-1 {
            width: 360px; height: 360px;
            top: -130px; right: -70px;
            background: radial-gradient(circle, var(--aurora-2), transparent 70%);
            animation: hero-orb 16s ease-in-out infinite;
        }
        .hero-orb-2 {
            width: 300px; height: 300px;
            bottom: -120px; left: -60px;
            background: radial-gradient(circle, var(--aurora-3), transparent 70%);
            animation: hero-orb 16s ease-in-out infinite reverse;
        }

        @keyframes hero-orb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(18px, -16px) scale(1.08); }
        }

        .hero-badge-live {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: var(--accent-amber);
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .live-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--accent-green);
            box-shadow: 0 0 12px var(--accent-green);
            animation: pulseDot 1.8s ease-in-out infinite;
        }

        @keyframes pulseDot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.45); opacity: .55; }
        }

        .hero h1 {
            letter-spacing: -.04em;
            line-height: 1.06;
        }

        .hero-title-animated {
            display: inline-block;
            color: #ffffff;
        }

        .hero-title-accent {
            color: var(--accent-orange);
            filter: drop-shadow(0 0 24px var(--accent-orange-glow));
            position: relative;
        }

        .hero-title-accent::after {
            content: '';
            position: absolute;
            left: 0; right: 0; bottom: -5px;
            height: 4px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--accent-orange), var(--accent-amber), var(--accent-green));
            opacity: 0.85;
        }

        .hero-ticker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            font-size: .82rem;
            color: var(--text-secondary);
        }

        /* ── 3D HOLOGRAPHIC TELEMETRY HUD ── */
        .hero-showcase-wrap {
            perspective: 1100px;
        }

        .hero-showcase {
            position: relative;
            width: min(100%, 360px);
            min-height: 315px;
            margin: 0 auto;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: left;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 26px;
            background: linear-gradient(145deg, rgba(255, 255, 255, .09), rgba(255, 255, 255, .03));
            box-shadow: inset 0 1px rgba(255, 255, 255, .2), 0 28px 70px rgba(0, 0, 0, .5);
            overflow: hidden;
            backdrop-filter: blur(24px);
            transform-style: preserve-3d;
            transition: transform 0.18s ease-out, box-shadow 0.3s ease;
        }

        .hero-showcase::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--sx, 50%) var(--sy, 50%), var(--accent-orange-glow), transparent 62%);
            pointer-events: none;
            opacity: 0.45;
        }

        .hud-row {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .hud-mini-card {
            padding: 11px 12px;
            border-radius: 14px;
            background: rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hud-mini-card small {
            display: block;
            font-size: .68rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .hud-mini-card strong {
            font-size: .95rem;
            color: #fff;
        }

        .showcase-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            background: rgba(52, 211, 153, 0.14);
            border: 1px solid rgba(52, 211, 153, 0.3);
            color: var(--accent-green);
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        /* ── STAT CARDS ── */
        .recipe-stat {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            padding: 18px 20px;
            height: 100%;
            box-shadow: 0 10px 32px rgba(0, 0, 0, .28);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
            backdrop-filter: blur(12px);
        }

        .recipe-stat:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 42px rgba(0, 0, 0, .4);
            border-color: var(--accent-orange);
        }

        .recipe-stat .stat-icon {
            width: 46px; height: 46px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .stat-col-1 .stat-icon { background: rgba(255, 122, 61, .16); color: var(--accent-orange); }
        .stat-col-2 .stat-icon { background: rgba(52, 211, 153, .16); color: var(--accent-green); }
        .stat-col-3 .stat-icon { background: rgba(167, 139, 250, .16); color: var(--accent-purple); }

        /* ── SMART TOOLBAR ── */
        .recipe-tools {
            background: rgba(14, 19, 36, 0.74);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            padding: 12px 16px;
            box-shadow: 0 10px 34px rgba(0, 0, 0, .28);
            backdrop-filter: blur(18px);
        }

        .instant-filter-wrap {
            position: relative;
            flex: 1 1 220px;
            max-width: 300px;
        }

        .instant-filter-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .instant-filter-input {
            padding-left: 34px;
            height: 36px;
            font-size: .85rem;
            border-radius: 999px !important;
            background: rgba(255, 255, 255, 0.06) !important;
        }

        /* ── CARDS, BADGES & OVERLAY ACTIONS ── */
        .card-media-wrap {
            position: relative;
            overflow: hidden;
        }

        .media-badges {
            position: absolute;
            left: 12px;
            bottom: 12px;
            display: flex;
            gap: 6px;
            z-index: 2;
        }

        .media-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(6, 9, 20, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #fff;
            font-size: .72rem;
            font-weight: 600;
        }

        .card-top-actions {
            position: absolute;
            top: 12px;
            right: 12px;
            display: flex;
            gap: 6px;
            z-index: 3;
        }

        .card-icon-btn {
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 50%;
            background: rgba(6, 9, 20, .75);
            backdrop-filter: blur(10px);
            color: #fff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .35);
            transition: .2s;
            display: grid;
            place-items: center;
        }

        .card-icon-btn:hover { transform: scale(1.1); background: rgba(6, 9, 20, .95); border-color: var(--accent-orange); }
        .favorite-btn { color: var(--accent-orange); }
        .favorite-btn.is-favorite,
        .compare-btn.is-compared {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 4px 20px var(--accent-orange-glow);
        }

        #recipe-grid { align-items: stretch; }
        .recipe-item { animation: recipeCardIn .45s ease both; }

        .recipe-item .food-card {
            position: relative;
            display: flex;
            flex-direction: column;
            border-color: var(--glass-border);
        }

        .recipe-item .food-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), var(--accent-orange-glow), transparent 55%);
            opacity: 0;
            transition: opacity 0.25s ease;
            pointer-events: none;
            z-index: 1;
        }

        .recipe-item .food-card:hover::before { opacity: 0.35; }

        .recipe-item .food-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 24px 62px rgba(0, 0, 0, .58);
            border-color: var(--accent-orange);
        }

        .recipe-item .food-photo,
        .recipe-item .food-placeholder {
            transition: transform .5s ease, filter .5s ease;
        }

        .recipe-item .food-card:hover .food-photo {
            transform: scale(1.06);
            filter: saturate(1.12) brightness(1.05);
        }

        .recipe-item .card-body-glass {
            position: relative;
            z-index: 2;
            padding: 1.35rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .recipe-item .category {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: .68rem;
        }

        .recipe-item h3 {
            letter-spacing: -.02em;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            color: #ffffff;
        }

        .recipe-item.is-list-col { width: 100%; flex: 0 0 100%; max-width: 100%; }
        .food-card.is-list { flex-direction: row !important; }
        .food-card.is-list .card-media-wrap { width: 280px; flex-shrink: 0; }
        .food-card.is-list .food-photo, .food-card.is-list .food-placeholder { height: 100%; min-height: 190px; }

        @media (max-width: 767px) {
            .food-card.is-list { flex-direction: column !important; }
            .food-card.is-list .card-media-wrap { width: 100%; }
        }

        .recipe-item.is-hidden { display: none !important; }

        @keyframes recipeCardIn {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── FLOATING COMPARE DOCK & AI ADVISOR FAB ── */
        .compare-dock {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(130%);
            z-index: 1200;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            border-radius: 999px;
            background: rgba(10, 14, 28, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(22px);
            transition: transform 0.3s cubic-bezier(.2, .8, .2, 1);
            max-width: 92vw;
        }

        .compare-dock.is-open { transform: translateX(-50%) translateY(0); }

        .ai-fab {
            position: fixed;
            bottom: 24px;
            left: 24px;
            z-index: 1150;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            color: #fff;
            font-weight: 700;
            font-size: .88rem;
            box-shadow: 0 10px 35px var(--accent-orange-glow);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .ai-fab:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 14px 44px var(--accent-orange-glow);
            color: #fff;
        }

        /* ── SIMULATOR RING & ADVISOR CHARTS ── */
        .sim-metric-box {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.045);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sim-range { accent-color: var(--accent-orange); cursor: pointer; }
        .margin-ring { width: 96px; height: 96px; transform: rotate(-90deg); }
        .margin-ring-bg { fill: none; stroke: rgba(255, 255, 255, 0.09); stroke-width: 8; }
        .margin-ring-fill {
            fill: none;
            stroke: var(--accent-green);
            stroke-width: 8;
            stroke-linecap: round;
            transition: stroke-dashoffset 0.3s ease, stroke 0.3s ease;
        }

        /* Deep navy surfaces keep the forest-green hero distinct. */
        html.recipe-index-page {
            color-scheme: dark;
            --bg-primary: #171827;
            --bg-secondary: #171827;
            --bg-card: #1e2030;
            --bg-card-hover: #252738;
            --glass: rgba(255, 255, 255, .04);
            --glass-border: rgba(255, 255, 255, .1);
            --glass-strong: rgba(255, 255, 255, .08);
            --accent-orange: #ff6a2a;
            --accent-secondary: #ff6a2a;
            --accent-amber: #ff6a2a;
            --accent-orange-glow: rgba(255, 106, 42, .22);
            --accent-green: #ff6a2a;
            --accent-green-glow: rgba(255, 106, 42, .18);
            --accent-purple: #ff6a2a;
            --accent-purple-glow: rgba(255, 106, 42, .18);
            --accent-cyan: #ff6a2a;
            --aurora-1: transparent;
            --aurora-2: transparent;
            --aurora-3: transparent;
            --text-primary: #f7f7fb;
            --text-secondary: #c4c5d0;
            --text-muted: #9294a5;
            --line: rgba(255, 255, 255, .1);
            --bs-body-bg: #171827;
            --bs-body-color: #f7f7fb;
            --bs-heading-color: #f7f7fb;
            --bs-secondary-color: #c4c5d0;
            --bs-border-color: rgba(255, 255, 255, .1);
            --bs-card-bg: #1e2030;
            --bs-card-border-color: rgba(255, 255, 255, .1);
        }

        body.recipe-index-page {
            background: #171827;
            color: #f7f7fb;
        }

        body.recipe-index-page .cosmic-backdrop,
        body.recipe-index-page .tech-grid-overlay,
        body.recipe-index-page .perspective-floor,
        body.recipe-index-page .cursor-spotlight,
        body.recipe-index-page #particles-bg {
            display: none !important;
        }

        body.recipe-index-page .navbar {
            background: #171827;
            border-bottom: 0;
            box-shadow: none;
            padding: 14px 0;
            backdrop-filter: none;
        }

        body.recipe-index-page .navbar-brand { color: #fff !important; }
        body.recipe-index-page .brand-mark {
            width: auto;
            height: auto;
            background: transparent;
            box-shadow: none;
            color: #ff9a68;
            font-size: 1.05rem;
        }
        body.recipe-index-page .vibe-switcher,
        body.recipe-index-page .cmd-trigger-btn { display: none !important; }
        body.recipe-index-page .navbar-search .form-control,
        body.recipe-index-page .navbar-search .form-select {
            background: #1e2030;
            color: #f7f7fb;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 10px;
        }
        body.recipe-index-page .navbar-search .form-control::placeholder { color: #9294a5; }
        body.recipe-index-page .navbar-search .form-select option { background: #1e2030; color: #f7f7fb; }
        body.recipe-index-page .navbar .btn-soft {
            color: #fff;
            border-color: rgba(255,255,255,.55);
            background: transparent;
        }

        body.recipe-index-page main.container {
            max-width: 1140px;
            padding-top: 46px !important;
        }
        body.recipe-index-page .hero {
            min-height: 368px;
            display: flex;
            align-items: center;
            padding: 50px clamp(28px, 5vw, 62px);
            border: 0;
            border-radius: 26px;
            background: #163f36;
            box-shadow: 0 24px 55px rgba(27, 73, 52, .12);
            color: #fff;
        }
        body.recipe-index-page .hero .row { width: 100%; }
        body.recipe-index-page .hero-badge-live {
            padding: 0;
            border: 0;
            background: transparent;
            color: #ffc09f;
        }
        body.recipe-index-page .hero-badge-live .live-dot { display: none; }
        body.recipe-index-page .hero h1 {
            font-size: clamp(2.6rem, 4.5vw, 3.5rem);
            letter-spacing: -.045em;
            line-height: 1.12;
        }
        body.recipe-index-page .hero-title-accent,
        body.recipe-index-page .hero-title-accent [data-char] {
            color: #ffc09f !important;
            -webkit-text-fill-color: #ffc09f !important;
            filter: none;
        }
        body.recipe-index-page .hero-title-accent::after { display: none; }
        body.recipe-index-page .hero p {
            max-width: 620px;
            color: rgba(255,255,255,.83);
            font-size: 1.08rem;
            line-height: 1.65;
        }
        body.recipe-index-page .hero-orb-1,
        body.recipe-index-page .hero-orb-2,
        body.recipe-index-page .hero-ticker,
        body.recipe-index-page .hero-cta { display: none !important; }
        body.recipe-index-page .hero-showcase-wrap { perspective: none; }
        body.recipe-index-page .hero-showcase {
            width: min(100%, 300px);
            min-height: 260px;
            padding: 24px 21px;
            border: 1px solid rgba(255,255,255,.24);
            border-radius: 26px;
            background: rgba(255,255,255,.14);
            box-shadow: none;
            backdrop-filter: blur(12px);
            transform: none !important;
            text-align: left;
        }
        body.recipe-index-page .hero-showcase::before { display: none; }
        body.recipe-index-page .hero-showcase .showcase-pill,
        body.recipe-index-page .hero-showcase .hud-row,
        body.recipe-index-page .hero-showcase > button { display: none !important; }
        body.recipe-index-page .hero-showcase .showcase-heading {
            color: rgba(255,255,255,.86);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .1em;
        }
        body.recipe-index-page .hero-showcase .showcase-illustration {
            width: 92px;
            height: 92px;
            margin: 15px auto 10px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #ffc09f;
            color: #124734;
            box-shadow: 0 0 0 11px rgba(255,192,159,.14);
            font-size: 2.8rem;
        }
        body.recipe-index-page .hero-showcase .showcase-copy {
            font-family: 'Playfair Display', serif;
            font-size: 1.42rem;
            font-weight: 700;
            line-height: 1.1;
        }
        body.recipe-index-page .hero-showcase .showcase-caption {
            color: rgba(255,255,255,.8);
            font-size: .82rem;
        }

        body.recipe-index-page .category-chip {
            padding: 9px 16px;
            border: 1px solid rgba(255,255,255,.12);
            background: #1e2030;
            color: #e4e4eb;
            backdrop-filter: none;
        }
        body.recipe-index-page .category-chip:hover {
            background: #252738;
            color: #fff;
            border-color: #ff6a2a;
        }
        body.recipe-index-page .category-chip.active {
            background: #ff6a2a;
            color: #fff;
            border-color: #ff6a2a;
            box-shadow: none;
        }
        body.recipe-index-page .recipe-stat {
            background: #1e2030;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 18px;
            box-shadow: none;
            backdrop-filter: none;
        }
        body.recipe-index-page .recipe-stat:hover {
            border-color: rgba(255,106,42,.55);
            box-shadow: 0 12px 28px rgba(0,0,0,.2);
        }
        body.recipe-index-page .stat-icon {
            background: rgba(255,106,42,.12) !important;
            color: #ff6a2a !important;
        }

        body.recipe-index-page .recipe-tools {
            background: #1e2030;
            border-color: rgba(255,255,255,.1);
            box-shadow: none;
            backdrop-filter: none;
        }
        body.recipe-index-page .form-control,
        body.recipe-index-page .form-select {
            background-color: #1e2030;
            border-color: rgba(255,255,255,.14);
            color: #f7f7fb;
        }
        body.recipe-index-page .form-control:focus,
        body.recipe-index-page .form-select:focus {
            background-color: #1e2030;
            color: #f7f7fb;
            box-shadow: 0 0 0 .2rem rgba(255,106,42,.18);
            border-color: #ff6a2a;
        }
        body.recipe-index-page .form-control::placeholder { color: #9294a5; }
        body.recipe-index-page .form-select option { background: #1e2030; color: #f7f7fb; }
        body.recipe-index-page .btn-brand {
            background: #ff6a2a;
            color: #fff;
            box-shadow: none;
        }
        body.recipe-index-page .btn-brand:hover { background: #e85a1d; color: #fff; }
        body.recipe-index-page .btn-soft {
            background: #1e2030;
            border-color: rgba(255,255,255,.14);
            color: #e4e4eb;
            backdrop-filter: none;
        }
        body.recipe-index-page .btn-soft:hover,
        body.recipe-index-page .btn-soft.is-active {
            background: #252738;
            border-color: #ff6a2a;
            color: #fff;
        }
        body.recipe-index-page .food-card {
            background: #1e2030;
            border-color: rgba(255,255,255,.1);
            box-shadow: 0 8px 24px rgba(0,0,0,.16);
            backdrop-filter: none;
        }
        body.recipe-index-page .recipe-item .food-card:hover {
            box-shadow: 0 16px 38px rgba(0,0,0,.28);
            border-color: rgba(255,106,42,.55);
        }
        body.recipe-index-page .recipe-item h3 { color: #f7f7fb; }
        body.recipe-index-page .media-badge {
            background: rgba(23,24,39,.9);
            color: #fff;
        }
        body.recipe-index-page .card-icon-btn {
            background: rgba(23,24,39,.9);
            border-color: rgba(255,255,255,.4);
        }
        body.recipe-index-page .media-badges i { color: #ff6a2a !important; }
        body.recipe-index-page .price { color: #ff6a2a; }
        body.recipe-index-page .section-title { color: #f7f7fb; }
        body.recipe-index-page .eyebrow { color: #ff6a2a; }
        body.recipe-index-page .modal-content,
        body.recipe-index-page .offcanvas {
            background: #1e2030;
            border-color: rgba(255,255,255,.1);
            color: #f7f7fb;
            backdrop-filter: none;
            box-shadow: 0 24px 60px rgba(0,0,0,.35);
        }
        body.recipe-index-page .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }
        body.recipe-index-page .sim-metric-box {
            background: #252738;
            border-color: rgba(255,255,255,.1);
        }
        body.recipe-index-page .pagination .page-link {
            background: #1e2030;
            border-color: rgba(255,255,255,.1);
            color: #e4e4eb;
            backdrop-filter: none;
        }
        body.recipe-index-page .pagination .active .page-link {
            background: #ff6a2a;
            border-color: #ff6a2a;
            color: #fff;
        }
        body.recipe-index-page footer {
            color: #9294a5;
            border-color: rgba(255,255,255,.1);
            background: #171827;
            backdrop-filter: none;
        }
        body.recipe-index-page .ai-fab {
            background: #ff6a2a;
            border-color: transparent;
            box-shadow: 0 8px 24px rgba(255,106,42,.22);
        }
        body.recipe-index-page .compare-dock,
        body.recipe-index-page .racik-toast {
            background: #1e2030;
            border-color: rgba(255,255,255,.1);
            color: #f7f7fb;
            box-shadow: 0 12px 36px rgba(0,0,0,.3);
            backdrop-filter: none;
        }

        .anime-reveal { opacity: 1; }
        @media (max-width: 767px) {
            body.recipe-index-page main.container { padding-top: 24px !important; }
            body.recipe-index-page .hero { min-height: 0; padding: 36px 24px; }
            body.recipe-index-page .hero h1 { font-size: 2.45rem; }
            body.recipe-index-page .hero-showcase { min-height: 230px; }
        }
    </style>
@endpush

@php
    $collection = $recipes->getCollection();
    $lowestCost = $collection->min('estimated_cost_per_portion');
    $fastestTime = $collection->min('preparation_time');
    $catalogJson = $collection->map(function ($r) {
        $img = $r->images->sortByDesc('is_primary')->first()?->image_path;
        $imgUrl = $img && filter_var($img, FILTER_VALIDATE_URL) ? $img : ($img ? asset('storage/' . $img) : null);
        return [
            'id' => $r->id,
            'title' => $r->title,
            'category' => $r->category->name,
            'business' => $r->business_name ?: $r->umkmProfile->business_name,
            'description' => $r->description ?: 'Resep kuliner pilihan UMKM dengan estimasi modal bahan baku yang terukur.',
            'portion' => (int) $r->portion,
            'time' => (int) $r->preparation_time,
            'cost' => (int) round($r->estimated_cost_per_portion),
            'total_cost' => (int) round($r->estimated_total_cost),
            'url' => route('recipes.show', $r),
            'image' => $imgUrl,
        ];
    })->values();
@endphp

@section('content')
    <section class="hero mb-4 fade-up anime-reveal">
        <div class="row align-items-center position-relative" style="z-index: 2">
            <div class="col-lg-7">
                <div class="hero-badge-live mb-3">
                    <span>Inspirasi kuliner untuk usahamu</span>
                </div>

                <h1 class="display-4 fw-bold mb-3">
                    <span class="hero-title-animated">Resep lezat,</span><br>
                    <span class="hero-title-animated hero-title-accent">peluang hebat.</span>
                </h1>

                <p class="lead mb-0">
                    Temukan resep rumahan favorit lengkap dengan estimasi biaya bahan baku untuk membantu usahamu tumbuh.
                </p>
            </div>

            <div class="col-lg-5 d-none d-lg-block hero-showcase-wrap">
                <div class="hero-showcase">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="showcase-heading">Pilihan hari ini</span>
                        <i class="bi bi-stars fs-4" style="color:#fff"></i>
                    </div>
                    <div class="showcase-illustration" aria-hidden="true"><i class="bi bi-egg-fried"></i></div>
                    <strong class="showcase-copy d-block">Rasa rumahan,<br>peluang masa depan.</strong>
                    <span class="showcase-caption">Resep teruji untuk ide usaha kamu.</span>
                </div>
            </div>
        </div>
    </section>

    @if ($isAdmin)
        <div class="alert border-0 shadow-sm d-flex align-items-center gap-2 mb-4" style="background: rgba(255,183,77,.12); color: #ffd180; border: 1px solid rgba(255,183,77,.2) !important;">
            <i class="bi bi-shield-check"></i>
            <span><strong>Mode admin:</strong> semua resep ditampilkan untuk pemeriksaan, termasuk resep yang masih menunggu persetujuan.</span>
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2 mb-4 fade-up anime-reveal">
        <a class="category-chip {{ !request('category') ? 'active' : '' }}" href="{{ route('recipes.index', request()->except('category', 'page')) }}">
            <i class="bi bi-grid-fill"></i>
            Semua resep
        </a>
        @foreach ($categories as $category)
            <a class="category-chip {{ request('category') == $category->id ? 'active' : '' }}" href="{{ route('recipes.index', array_merge(request()->except('page'), ['category' => $category->id])) }}">
                <i class="bi bi-tag"></i>
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="row g-3 mb-5 fade-up anime-reveal">
        <div class="col-md-4 stat-col-1">
            <div class="recipe-stat d-flex gap-3 align-items-center">
                <div class="stat-icon"><i class="bi bi-journal-richtext"></i></div>
                <div>
                    <div class="small" style="color: var(--text-muted)">Koleksi resep</div>
                    <strong class="h4 mb-0"><span class="count-up" data-target="{{ $recipes->total() }}">{{ $recipes->total() }}</span>+</strong>
                </div>
            </div>
        </div>
        <div class="col-md-4 stat-col-2">
            <div class="recipe-stat d-flex gap-3 align-items-center">
                <div class="stat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                <div>
                    <div class="small" style="color: var(--text-muted)">Cocok untuk mulai usaha</div>
                    <strong class="h4 mb-0">Modal terukur</strong>
                </div>
            </div>
        </div>
        <div class="col-md-4 stat-col-3">
            <div class="recipe-stat d-flex gap-3 align-items-center">
                <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
                <div>
                    <div class="small" style="color: var(--text-muted)">Resep favoritmu</div>
                    <strong class="h4 mb-0" id="favorite-count">0 resep</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3 fade-up">
        <div>
            <div class="eyebrow">Eksplorasi Menu & Modal</div>
            <h2 class="section-title mb-0">Resep terpopuler</h2>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('recipes.index', array_merge(request()->except('page'), ['sort' => 'newest'])) }}"
               class="btn btn-sm btn-soft rounded-pill px-3 {{ !request('sort') || request('sort') === 'newest' ? 'is-active' : '' }}">
                <i class="bi bi-clock-history me-1"></i>Terbaru
            </a>
            <a href="{{ route('recipes.index', array_merge(request()->except('page'), ['sort' => 'cost'])) }}"
               class="btn btn-sm btn-soft rounded-pill px-3 {{ request('sort') === 'cost' ? 'is-active' : '' }}">
                <i class="bi bi-coin me-1"></i>Modal Termurah
            </a>
            <button type="button" class="btn btn-brand btn-sm rounded-pill px-3" id="random-recipe">
                <i class="bi bi-shuffle me-1"></i> Pilihkan saya
            </button>
        </div>
    </div>

    <div class="recipe-tools d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 fade-up">
        <div class="instant-filter-wrap">
            <i class="bi bi-funnel"></i>
            <input type="search" id="instant-filter" class="form-control instant-filter-input" placeholder="Filter cepat di halaman ini...">
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-soft rounded-pill px-3" data-quick-tag="fast">
                <i class="bi bi-lightning me-1" style="color:var(--accent-amber)"></i>≤ 20 mnt
            </button>
            <button type="button" class="btn btn-sm btn-soft rounded-pill px-3" data-quick-tag="budget">
                <i class="bi bi-piggy-bank me-1" style="color:var(--accent-green)"></i>Hemat ≤ 15rb
            </button>
            <button type="button" class="btn btn-sm btn-soft rounded-pill px-3" id="show-favorites">
                <i class="bi bi-heart me-1"></i> @auth Favorit saya @else Masuk untuk favorit @endauth
            </button>
            <div class="btn-group" role="group" aria-label="Pilih mode tampilan">
                <button type="button" class="btn btn-sm btn-soft is-active" id="grid-view" aria-label="Tampilan kartu">
                    <i class="bi bi-grid-3x3-gap"></i>
                </button>
                <button type="button" class="btn btn-sm btn-soft" id="list-view" aria-label="Tampilan daftar">
                    <i class="bi bi-list-ul"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4" id="recipe-grid">
        @forelse ($recipes as $r)
            @php
                $image = $r->images->sortByDesc('is_primary')->first()?->image_path;
                $imageUrl = $image && filter_var($image, FILTER_VALIDATE_URL)
                    ? $image
                    : ($image ? asset('storage/' . $image) : null);
                $businessName = $r->business_name ?: $r->umkmProfile->business_name;
            @endphp

            <div class="col-sm-6 col-lg-4 recipe-item"
                 data-recipe-id="{{ $r->id }}"
                 data-recipe-title="{{ strtolower($r->title) }}"
                 data-recipe-cost="{{ (int) round($r->estimated_cost_per_portion) }}"
                 data-recipe-time="{{ (int) $r->preparation_time }}"
                 data-recipe-search="{{ strtolower($r->title . ' ' . $r->category->name . ' ' . $businessName) }}">
                <article class="food-card h-100 position-relative">
                    <div class="card-media-wrap">
                        <div class="card-top-actions">
                            <button type="button" class="card-icon-btn" data-quick-peek="{{ $r->id }}" title="Pratinjau Cepat">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="card-icon-btn compare-btn" data-compare="{{ $r->id }}" title="Bandingkan Resep">
                                <i class="bi bi-arrow-left-right"></i>
                            </button>
                            <button type="button" class="card-icon-btn favorite-btn" data-favorite="{{ $r->id }}" data-title="{{ $r->title }}" aria-label="Simpan {{ $r->title }}">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="media-badges">
                            <span class="media-badge"><i class="bi bi-clock" style="color:var(--accent-amber)"></i> {{ $r->preparation_time }} mnt</span>
                            <span class="media-badge"><i class="bi bi-people" style="color:var(--accent-green)"></i> {{ $r->portion }} porsi</span>
                        </div>

                        @if ($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="Foto {{ $r->title }}"
                                class="food-photo"
                                loading="lazy"
                            >
                        @else
                            <div class="food-placeholder">🍲</div>
                        @endif
                    </div>

                    <div class="card-body-glass">
                        <div class="category">{{ $r->category->name }}</div>
                        <h3 class="h5 mt-2 mb-2">{{ $r->title }}</h3>

                        @if ($isAdmin)
                            <span class="badge rounded-pill align-self-start mb-2" style="background: {{ $r->status === 'published' ? 'rgba(52,211,153,.15)' : ($r->status === 'rejected' ? 'rgba(255,100,100,.15)' : 'rgba(255,183,77,.15)') }}; color: {{ $r->status === 'published' ? 'var(--accent-green)' : ($r->status === 'rejected' ? '#ff8585' : '#ffd180') }}">
                                {{ ['pending' => 'Menunggu Persetujuan', 'published' => 'Diterbitkan', 'rejected' => 'Ditolak'][$r->status] ?? $r->status }}
                            </span>

                            @if ($r->status === 'pending')
                                <div class="d-flex gap-2 mb-3">
                                    <form method="POST" action="{{ route('admin.recipes.status', $r) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="published">
                                        <button class="btn btn-sm rounded-pill" type="submit" style="background: rgba(52,211,153,.15); color: var(--accent-green); border: 1px solid rgba(52,211,153,.25)">
                                            <i class="bi bi-check-lg me-1"></i> Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.recipes.status', $r) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-sm rounded-pill" type="submit" style="background: rgba(255,100,100,.12); color: #ff8585; border: 1px solid rgba(255,100,100,.2)">
                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <a class="btn btn-sm btn-soft rounded-pill align-self-start mb-3" href="{{ route('admin.recipes.edit', $r) }}">
                                <i class="bi bi-pencil me-1"></i> Edit resep
                            </a>
                        @endif

                        <p class="small mb-3" style="color: var(--text-muted)">
                            <i class="bi bi-shop me-1" style="color: var(--accent-purple)"></i>
                            {{ $businessName }}
                        </p>

                        <div class="mt-auto pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color: var(--line) !important;">
                            <div>
                                <div class="small" style="font-size: .7rem; color: var(--text-muted)">Estimasi modal</div>
                                <span class="price">
                                    Rp{{ number_format($r->estimated_cost_per_portion, 0, ',', '.') }}
                                    <small style="color: var(--text-muted); font-weight: normal">/ porsi</small>
                                </span>
                            </div>

                            <div class="d-flex gap-1">
                                <button
                                    type="button"
                                    class="btn btn-soft btn-sm rounded-pill px-2"
                                    title="Simulasi Cuan Resep Ini"
                                    data-open-simulator
                                    data-title="{{ $r->title }}"
                                    data-cost="{{ (int) round($r->estimated_cost_per_portion) }}"
                                >
                                    <i class="bi bi-calculator" style="color: var(--accent-amber)"></i>
                                </button>
                                <a
                                    class="btn btn-brand btn-sm rounded-pill px-3"
                                    href="{{ route('recipes.show', $r) }}"
                                >
                                    Detail <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="food-card p-5 text-center">
                    <div class="display-4 mb-3">🍽️</div>
                    <h3>Resep belum ditemukan</h3>
                    <p class="mb-0" style="color: var(--text-secondary)">
                        Coba kategori atau kata kunci yang berbeda.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="filter-empty" class="food-card p-4 text-center d-none mt-4">
        <i class="bi bi-search fs-3" style="color: var(--text-muted)"></i>
        <p class="mb-0 mt-2" style="color: var(--text-muted)">Tidak ada resep yang cocok dengan filter di halaman ini.</p>
    </div>

    <div id="favorite-empty" class="food-card p-4 text-center d-none mt-4">
        <i class="bi bi-heart fs-3" style="color: var(--text-muted)"></i>
        <p class="mb-0 mt-2" style="color: var(--text-muted)">Belum ada resep favorit di halaman ini.</p>
    </div>

    <div class="mt-5">
        {{ $recipes->links('pagination::bootstrap-5') }}
    </div>

    <!-- Floating Business Advisor FAB -->
    <button type="button" class="ai-fab d-none d-md-inline-flex" data-bs-toggle="offcanvas" data-bs-target="#advisorOffcanvas">
        <i class="bi bi-robot"></i>
        <span>Asisten Bisnis</span>
    </button>

    <!-- Floating Compare Dock -->
    <div class="compare-dock" id="compare-dock">
        <i class="bi bi-arrow-left-right" style="color:var(--accent-orange)"></i>
        <span class="small fw-semibold" id="compare-dock-label">0/2 resep dipilih</span>
        <button type="button" class="btn btn-sm btn-brand rounded-pill px-3" id="open-compare-modal" disabled>Bandingkan</button>
        <button type="button" class="btn btn-sm btn-soft rounded-circle" id="clear-compare" title="Reset"><i class="bi bi-x-lg"></i></button>
    </div>

    <!-- Quick Peek Modal -->
    <div class="modal fade" id="quickPeekModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden">
                <div id="qp-image-wrap" class="position-relative" style="max-height:220px;overflow:hidden">
                    <img id="qp-image" src="" alt="" class="w-100 object-fit-cover" style="height:220px">
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="category" id="qp-category"></span>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <h3 class="h4 fw-bold mt-2 mb-1" id="qp-title" style="font-family:'Inter',sans-serif"></h3>
                    <div class="small mb-3" style="color:var(--text-muted)" id="qp-meta"></div>
                    <p class="small mb-4" id="qp-desc" style="color:var(--text-secondary);line-height:1.6"></p>
                    <div class="d-flex justify-content-between align-items-center p-3 rounded-4 mb-3" style="background:rgba(255,255,255,.04);border:1px solid var(--glass-border)">
                        <span class="small" style="color:var(--text-secondary)">Modal per porsi</span>
                        <strong class="fs-5" id="qp-cost" style="color:var(--accent-green)"></strong>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-soft flex-fill" id="qp-sim-btn"><i class="bi bi-calculator me-1"></i> Simulasi Cuan</button>
                        <a href="#" class="btn btn-brand flex-fill" id="qp-detail-link">Buka Resep <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Compare 2 Recipes Modal -->
    <div class="modal fade" id="compareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="eyebrow">Analisis Perbandingan</div>
                        <h3 class="h4 mb-0" style="font-family:'Inter',sans-serif;font-weight:700">Perbandingan 2 Resep</h3>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div id="compare-body" class="row g-3"></div>
            </div>
        </div>
    </div>

    <!-- Smart Business Profit Simulator Modal -->
    <div class="modal fade" id="profitSimulatorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="eyebrow">Kalkulator Cuan UMKM</div>
                        <h3 class="h4 mb-0 mt-1" id="sim-recipe-title" style="font-family:'Inter',sans-serif;font-weight:700">Simulasi Usaha Kuliner</h3>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="row g-4 align-items-center">
                    <div class="col-md-7">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span style="color:var(--text-secondary)">Modal bahan / porsi</span>
                                <strong id="sim-cost-label" style="color:var(--accent-green)">Rp12.000</strong>
                            </div>
                            <input type="range" class="form-range sim-range" id="sim-cost-input" min="1000" max="150000" step="500" value="12000">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span style="color:var(--text-secondary)">Harga jual / porsi</span>
                                <strong id="sim-price-label" style="color:var(--accent-orange)">Rp20.000</strong>
                            </div>
                            <input type="range" class="form-range sim-range" id="sim-price-input" min="2000" max="300000" step="500" value="20000">
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-markup="1.35">Hemat (+35%)</button>
                                <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-markup="1.6">Ideal (+60%)</button>
                                <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-markup="2.0">Premium (+100%)</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span style="color:var(--text-secondary)">Biaya kemasan & ops / porsi</span>
                                <strong id="sim-ops-label">Rp1.500</strong>
                            </div>
                            <input type="range" class="form-range sim-range" id="sim-ops-input" min="0" max="20000" step="500" value="1500">
                        </div>

                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span style="color:var(--text-secondary)">Target penjualan / hari</span>
                                <strong id="sim-qty-label" style="color:var(--accent-purple)">25 porsi</strong>
                            </div>
                            <input type="range" class="form-range sim-range" id="sim-qty-input" min="1" max="300" step="1" value="25">
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="sim-metric-box text-center mb-3">
                            <div class="position-relative d-inline-flex align-items-center justify-content-center">
                                <svg class="margin-ring" viewBox="0 0 100 100">
                                    <circle class="margin-ring-bg" cx="50" cy="50" r="42"></circle>
                                    <circle class="margin-ring-fill" id="sim-ring-fill" cx="50" cy="50" r="42" stroke-dasharray="263.89" stroke-dashoffset="130"></circle>
                                </svg>
                                <div class="position-absolute text-center">
                                    <div class="fw-bold fs-5" id="sim-margin-pct">32%</div>
                                    <div style="font-size:.65rem;color:var(--text-muted)">MARGIN</div>
                                </div>
                            </div>
                            <div class="mt-2 small" style="color:var(--text-secondary)">Laba bersih / porsi</div>
                            <div class="fs-4 fw-bold" id="sim-profit-portion" style="color:var(--accent-green)">Rp6.500</div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <div class="sim-metric-box">
                                    <div style="font-size:.7rem;color:var(--text-muted)">Omzet / bulan</div>
                                    <div class="fw-bold small" id="sim-revenue-month">Rp15 jt</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="sim-metric-box">
                                    <div style="font-size:.7rem;color:var(--text-muted)">Profit / bulan</div>
                                    <div class="fw-bold small" id="sim-profit-month" style="color:var(--accent-orange)">Rp4,8 jt</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Offcanvas Smart Business Advisor & BEP Projection -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="advisorOffcanvas" style="width: min(100vw, 440px)">
        <div class="offcanvas-header border-bottom" style="border-color: var(--line) !important">
            <div>
                <div class="eyebrow" style="font-size:.68rem">Asisten Cerdas UMKM</div>
                <h5 class="offcanvas-title fw-bold" style="font-family:'Inter',sans-serif">Rekomendasi & Proyeksi BEP</h5>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav nav-pills gap-2 mb-3" role="tablist">
                <li class="nav-item flex-fill">
                    <button class="btn btn-sm btn-soft w-100 active" data-bs-toggle="pill" data-bs-target="#tab-budget" type="button">Filter Budget</button>
                </li>
                <li class="nav-item flex-fill">
                    <button class="btn btn-sm btn-soft w-100" data-bs-toggle="pill" data-bs-target="#tab-bep" type="button">Proyeksi BEP</button>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="tab-budget">
                    <div class="sim-metric-box mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span style="color:var(--text-secondary)">Maksimal modal / porsi</span>
                            <strong id="adv-budget-val" style="color:var(--accent-green)">Rp25.000</strong>
                        </div>
                        <input type="range" class="form-range sim-range" id="adv-budget-range" min="3000" max="100000" step="1000" value="25000">
                        <div class="d-flex justify-content-between small mt-2 mb-1">
                            <span style="color:var(--text-secondary)">Maksimal waktu masak</span>
                            <strong id="adv-time-val" style="color:var(--accent-amber)">60 menit</strong>
                        </div>
                        <input type="range" class="form-range sim-range" id="adv-time-range" min="5" max="120" step="5" value="60">
                    </div>
                    <div class="small mb-2" style="color:var(--text-muted)" id="adv-match-count">Menampilkan menu sesuai targetmu:</div>
                    <div class="d-grid gap-2" id="adv-results"></div>
                </div>

                <div class="tab-pane fade" id="tab-bep">
                    <div class="sim-metric-box mb-3">
                        <label class="form-label small mb-1">Modal Awal Usaha (alat, booth, bahan awal)</label>
                        <input type="number" id="bep-capital" class="form-control form-control-sm mb-2" value="1500000" min="100000" step="100000">

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small mb-1">Laba bersih / porsi</label>
                                <input type="number" id="bep-profit-unit" class="form-control form-control-sm" value="7000" min="500" step="500">
                            </div>
                            <div class="col-6">
                                <label class="form-label small mb-1">Target porsi / hari</label>
                                <input type="number" id="bep-daily-qty" class="form-control form-control-sm" value="25" min="1" step="1">
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="sim-metric-box text-center">
                                <div style="font-size:.7rem;color:var(--text-muted)">Estimasi Balik Modal</div>
                                <strong class="fs-4" id="bep-days" style="color:var(--accent-green)">9 hari</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="sim-metric-box text-center">
                                <div style="font-size:.7rem;color:var(--text-muted)">Total Porsi BEP</div>
                                <strong class="fs-4" id="bep-portions" style="color:var(--accent-amber)">215 porsi</strong>
                            </div>
                        </div>
                    </div>

                    <div class="sim-metric-box">
                        <div class="small fw-semibold mb-2" style="color:var(--text-secondary)">Grafik Akumulasi Cashflow (4 Minggu)</div>
                        <svg id="bep-chart-svg" viewBox="0 0 320 130" class="w-100" style="height:130px"></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const catalog = @json($catalogJson);
            const formatRp = (num) => 'Rp' + Math.round(num).toLocaleString('id-ID');

            // 1. Rotating Hero Ticker
            const tickerEl = document.getElementById('hero-ticker-text');
            const tickerLines = [
                'Kalkulator Cuan Real-time • Skala Porsi Otomatis • Proyeksi BEP 30 Hari',
                'Tekan Ctrl+K untuk Command Palette & Ganti 4 Atmosfer Tema di Navbar',
                'Klik ikon mata untuk Pratinjau Cepat atau ikon panah untuk Bandingkan 2 Resep'
            ];
            let tickerIdx = 0;
            if (tickerEl) {
                setInterval(() => {
                    tickerIdx = (tickerIdx + 1) % tickerLines.length;
                    tickerEl.textContent = tickerLines[tickerIdx];
                }, 4200);
            }

            // 2. 3D Mouse Tilt on Hero Showcase
            const tiltCard = document.getElementById('hero-tilt-card');
            if (tiltCard && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                tiltCard.addEventListener('mousemove', (e) => {
                    const rect = tiltCard.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width;
                    const y = (e.clientY - rect.top) / rect.height;
                    tiltCard.style.setProperty('--sx', `${x * 100}%`);
                    tiltCard.style.setProperty('--sy', `${y * 100}%`);
                    tiltCard.style.transform = `rotateX(${(0.5 - y) * 14}deg) rotateY(${(x - 0.5) * 14}deg) scale(1.02)`;
                });
                tiltCard.addEventListener('mouseleave', () => {
                    tiltCard.style.transform = 'rotateX(0) rotateY(0) scale(1)';
                });
            }

            // 3. Cursor-Follow Spotlight on Recipe Cards
            document.querySelectorAll('.recipe-item .food-card').forEach((card) => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                    card.style.setProperty('--my', `${e.clientY - rect.top}px`);
                });
            });

            // 4. Animated Stat Counters
            document.querySelectorAll('.count-up').forEach((el) => {
                const target = parseInt(el.dataset.target || '0', 10);
                if (!target || target <= 0) return;
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 24));
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) { el.textContent = target; clearInterval(timer); }
                    else { el.textContent = current; }
                }, 25);
            });

            // 5. Favorites + Instant Filter + Quick Tags + Grid/List View
            const storageKey = @json('racikusaha-favorites-' . (auth()->id() ?? 'guest'));
            const isAuthenticated = @json(auth()->check());
            const loginUrl = @json(route('login'));
            const getFavorites = () => JSON.parse(localStorage.getItem(storageKey) || '[]');
            const saveFavorites = (items) => localStorage.setItem(storageKey, JSON.stringify(items));
            const favButtons = [...document.querySelectorAll('[data-favorite]')];
            const countEl = document.getElementById('favorite-count');
            const favoriteEmpty = document.getElementById('favorite-empty');
            const filterEmpty = document.getElementById('filter-empty');
            const favoriteFilter = document.getElementById('show-favorites');
            const instantFilter = document.getElementById('instant-filter');
            const quickTagBtns = [...document.querySelectorAll('[data-quick-tag]')];
            let activeQuickTag = null;

            const refreshFavorites = () => {
                const favorites = getFavorites();
                favButtons.forEach((button) => {
                    const active = favorites.includes(button.dataset.favorite);
                    button.classList.toggle('is-favorite', active);
                    button.querySelector('i').className = active ? 'bi bi-heart-fill' : 'bi bi-heart';
                });
                if (countEl) countEl.textContent = `${favorites.length} resep`;
            };

            const applyFilters = () => {
                const showingFav = favoriteFilter?.dataset.showing === 'true';
                const query = (instantFilter?.value || '').trim().toLowerCase();
                const favorites = getFavorites();
                let visible = 0;

                document.querySelectorAll('.recipe-item').forEach((item) => {
                    const isFav = favorites.includes(item.dataset.recipeId);
                    const matchesText = !query || (item.dataset.recipeSearch || '').includes(query);
                    const cost = parseInt(item.dataset.recipeCost || '0', 10);
                    const time = parseInt(item.dataset.recipeTime || '0', 10);
                    const matchesTag =
                        !activeQuickTag ||
                        (activeQuickTag === 'fast' && time <= 20) ||
                        (activeQuickTag === 'budget' && cost <= 15000);

                    const hidden = (showingFav && !isFav) || !matchesText || !matchesTag;
                    item.classList.toggle('is-hidden', hidden);
                    if (!hidden) visible++;
                });

                favoriteEmpty?.classList.toggle('d-none', !showingFav || visible > 0 || query.length > 0 || activeQuickTag !== null);
                filterEmpty?.classList.toggle('d-none', !((query.length > 0 || activeQuickTag !== null) && visible === 0));
            };

            quickTagBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const tag = btn.dataset.quickTag;
                    activeQuickTag = activeQuickTag === tag ? null : tag;
                    quickTagBtns.forEach((b) => b.classList.toggle('is-active', b.dataset.quickTag === activeQuickTag));
                    applyFilters();
                });
            });

            favButtons.forEach((button) => button.addEventListener('click', () => {
                if (!isAuthenticated) { window.location.href = loginUrl; return; }
                const favorites = getFavorites();
                const id = button.dataset.favorite;
                const adding = !favorites.includes(id);
                saveFavorites(adding ? [...favorites, id] : favorites.filter((item) => item !== id));
                refreshFavorites();
                applyFilters();
                window.racikToast?.(
                    adding ? `"${button.dataset.title}" disimpan ke favorit!` : `"${button.dataset.title}" dihapus dari favorit.`,
                    adding ? 'bi-heart-fill' : 'bi-heart',
                    adding ? 'var(--accent-orange)' : 'var(--text-secondary)'
                );
            }));

            favoriteFilter?.addEventListener('click', (event) => {
                if (!isAuthenticated) { window.location.href = loginUrl; return; }
                const showing = event.currentTarget.dataset.showing === 'true';
                event.currentTarget.dataset.showing = showing ? 'false' : 'true';
                event.currentTarget.classList.toggle('is-active', !showing);
                event.currentTarget.innerHTML = showing
                    ? '<i class="bi bi-heart me-1"></i> Favorit saya'
                    : '<i class="bi bi-grid me-1"></i> Semua resep';
                applyFilters();
            });

            instantFilter?.addEventListener('input', applyFilters);

            const gridBtn = document.getElementById('grid-view');
            const listBtn = document.getElementById('list-view');
            const setView = (list) => {
                document.querySelectorAll('.recipe-item').forEach((col) => col.classList.toggle('is-list-col', list));
                document.querySelectorAll('.food-card').forEach((card) => card.classList.toggle('is-list', list));
                gridBtn?.classList.toggle('is-active', !list);
                listBtn?.classList.toggle('is-active', list);
            };
            gridBtn?.addEventListener('click', () => setView(false));
            listBtn?.addEventListener('click', () => setView(true));

            const pickRandom = () => {
                const items = [...document.querySelectorAll('.recipe-item:not(.is-hidden)')];
                if (!items.length) return;
                const selected = items[Math.floor(Math.random() * items.length)];
                selected.scrollIntoView({ behavior: 'smooth', block: 'center' });
                selected.querySelector('.food-card')?.animate([
                    { transform: 'scale(1)' }, { transform: 'scale(1.04)' }, { transform: 'scale(1)' }
                ], { duration: 850 });
                const title = selected.querySelector('h3')?.textContent?.trim();
                if (title) window.racikToast?.(`Rekomendasi untukmu: ${title}`, 'bi-shuffle', 'var(--accent-green)');
            };
            document.getElementById('random-recipe')?.addEventListener('click', pickRandom);
            document.getElementById('hero-random-recipe')?.addEventListener('click', pickRandom);

            // 6. Smart Profit Simulator Modal
            const simModalEl = document.getElementById('profitSimulatorModal');
            let openSimulatorFn = null;
            if (simModalEl && typeof bootstrap !== 'undefined') {
                const simModal = new bootstrap.Modal(simModalEl);
                const costIn = document.getElementById('sim-cost-input');
                const priceIn = document.getElementById('sim-price-input');
                const opsIn = document.getElementById('sim-ops-input');
                const qtyIn = document.getElementById('sim-qty-input');

                const updateSimulator = () => {
                    const cost = Number(costIn.value);
                    const price = Number(priceIn.value);
                    const ops = Number(opsIn.value);
                    const qty = Number(qtyIn.value);
                    const profitPerPortion = price - (cost + ops);
                    const margin = price > 0 ? Math.max(-100, Math.min(100, (profitPerPortion / price) * 100)) : 0;
                    const revMonth = price * qty * 30;
                    const profitMonth = profitPerPortion * qty * 30;

                    document.getElementById('sim-cost-label').textContent = formatRp(cost);
                    document.getElementById('sim-price-label').textContent = formatRp(price);
                    document.getElementById('sim-ops-label').textContent = formatRp(ops);
                    document.getElementById('sim-qty-label').textContent = `${qty} porsi`;

                    const profitEl = document.getElementById('sim-profit-portion');
                    profitEl.textContent = formatRp(profitPerPortion);
                    profitEl.style.color = profitPerPortion >= 0 ? 'var(--accent-green)' : '#ff6b6b';

                    document.getElementById('sim-margin-pct').textContent = `${Math.round(margin)}%`;
                    document.getElementById('sim-revenue-month').textContent = formatRp(revMonth);
                    const profMonthEl = document.getElementById('sim-profit-month');
                    profMonthEl.textContent = formatRp(profitMonth);
                    profMonthEl.style.color = profitMonth >= 0 ? 'var(--accent-orange)' : '#ff6b6b';

                    const ring = document.getElementById('sim-ring-fill');
                    const circumference = 263.89;
                    const clampedPct = Math.max(0, Math.min(100, margin));
                    ring.style.strokeDashoffset = circumference - (clampedPct / 100) * circumference;
                    ring.style.stroke = margin >= 25 ? 'var(--accent-green)' : (margin > 0 ? 'var(--accent-amber)' : '#ff6b6b');
                };

                [costIn, priceIn, opsIn, qtyIn].forEach((input) => input.addEventListener('input', updateSimulator));
                document.querySelectorAll('[data-markup]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const base = Number(costIn.value) + Number(opsIn.value);
                        const target = Math.ceil((base * Number(btn.dataset.markup)) / 500) * 500;
                        priceIn.value = Math.min(Number(priceIn.max), Math.max(Number(priceIn.min), target));
                        updateSimulator();
                    });
                });

                openSimulatorFn = (title, rawCost) => {
                    const cost = Math.max(1000, Number(rawCost) || 12000);
                    document.getElementById('sim-recipe-title').textContent = title || 'Simulasi Usaha Kuliner';
                    costIn.max = Math.max(150000, cost * 3);
                    costIn.value = cost;
                    priceIn.max = Math.max(300000, cost * 5);
                    priceIn.value = Math.ceil((cost * 1.65) / 500) * 500;
                    updateSimulator();
                    simModal.show();
                };

                document.querySelectorAll('[data-open-simulator]').forEach((btn) => {
                    btn.addEventListener('click', () => openSimulatorFn(btn.dataset.title, btn.dataset.cost));
                });

                updateSimulator();
            }

            // 7. Quick Peek HUD Modal
            const qpModalEl = document.getElementById('quickPeekModal');
            if (qpModalEl && typeof bootstrap !== 'undefined') {
                const qpModal = new bootstrap.Modal(qpModalEl);
                document.querySelectorAll('[data-quick-peek]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const item = catalog.find((r) => String(r.id) === String(btn.dataset.quickPeek));
                        if (!item) return;
                        const imgWrap = document.getElementById('qp-image-wrap');
                        const imgEl = document.getElementById('qp-image');
                        if (item.image) {
                            imgEl.src = item.image;
                            imgEl.alt = item.title;
                            imgWrap.classList.remove('d-none');
                        } else {
                            imgWrap.classList.add('d-none');
                        }
                        document.getElementById('qp-category').textContent = item.category;
                        document.getElementById('qp-title').textContent = item.title;
                        document.getElementById('qp-meta').textContent = `${item.business} • ${item.time} menit • ${item.portion} porsi`;
                        document.getElementById('qp-desc').textContent = item.description;
                        document.getElementById('qp-cost').textContent = formatRp(item.cost);
                        document.getElementById('qp-detail-link').href = item.url;
                        document.getElementById('qp-sim-btn').onclick = () => {
                            qpModal.hide();
                            openSimulatorFn?.(item.title, item.cost);
                        };
                        qpModal.show();
                    });
                });
            }

            // 8. Compare 2 Recipes Dock & Modal
            let comparedIds = [];
            const dock = document.getElementById('compare-dock');
            const dockLabel = document.getElementById('compare-dock-label');
            const openCompareBtn = document.getElementById('open-compare-modal');
            const compareBtns = [...document.querySelectorAll('[data-compare]')];

            const syncCompareUI = () => {
                compareBtns.forEach((b) => b.classList.toggle('is-compared', comparedIds.includes(b.dataset.compare)));
                if (dock) dock.classList.toggle('is-open', comparedIds.length > 0);
                if (dockLabel) dockLabel.textContent = `${comparedIds.length}/2 resep dipilih`;
                if (openCompareBtn) openCompareBtn.disabled = comparedIds.length !== 2;
            };

            compareBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.compare;
                    if (comparedIds.includes(id)) {
                        comparedIds = comparedIds.filter((x) => x !== id);
                    } else {
                        if (comparedIds.length >= 2) comparedIds.shift();
                        comparedIds.push(id);
                    }
                    syncCompareUI();
                });
            });

            document.getElementById('clear-compare')?.addEventListener('click', () => {
                comparedIds = [];
                syncCompareUI();
            });

            const compareModalEl = document.getElementById('compareModal');
            if (compareModalEl && typeof bootstrap !== 'undefined') {
                const compareModal = new bootstrap.Modal(compareModalEl);
                openCompareBtn?.addEventListener('click', () => {
                    const items = comparedIds.map((id) => catalog.find((r) => String(r.id) === String(id))).filter(Boolean);
                    if (items.length !== 2) return;
                    const body = document.getElementById('compare-body');
                    const maxCost = Math.max(1, items[0].cost, items[1].cost);
                    const maxTime = Math.max(1, items[0].time, items[1].time);
                    const cheaperId = items[0].cost <= items[1].cost ? items[0].id : items[1].id;

                    body.innerHTML = items.map((item) => {
                        const estMarginPrice = Math.ceil((item.cost * 1.6) / 500) * 500;
                        const profit100 = (estMarginPrice - item.cost) * 100;
                        return `
                            <div class="col-md-6">
                                <div class="sim-metric-box h-100 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="category">${item.category}</span>
                                        ${item.id === cheaperId ? '<span class="badge rounded-pill" style="background:rgba(52,211,153,.18);color:var(--accent-green)">Lebih Hemat</span>' : ''}
                                    </div>
                                    <h5 class="fw-bold mb-1" style="font-family:Inter,sans-serif">${item.title}</h5>
                                    <div class="small mb-3" style="color:var(--text-muted)">${item.business}</div>

                                    <div class="mb-2 small">
                                        <div class="d-flex justify-content-between"><span>Modal / Porsi</span><strong style="color:var(--accent-green)">${formatRp(item.cost)}</strong></div>
                                        <div class="progress mt-1" style="height:6px;background:rgba(255,255,255,.08)"><div class="progress-bar" style="width:${(item.cost/maxCost)*100}%;background:var(--accent-green)"></div></div>
                                    </div>
                                    <div class="mb-2 small">
                                        <div class="d-flex justify-content-between"><span>Waktu Masak</span><strong style="color:var(--accent-amber)">${item.time} menit</strong></div>
                                        <div class="progress mt-1" style="height:6px;background:rgba(255,255,255,.08)"><div class="progress-bar" style="width:${(item.time/maxTime)*100}%;background:var(--accent-amber)"></div></div>
                                    </div>
                                    <div class="small mb-3">
                                        <div class="d-flex justify-content-between"><span>Est. Profit (100 porsi @+60%)</span><strong style="color:var(--accent-orange)">${formatRp(profit100)}</strong></div>
                                    </div>
                                    <a href="${item.url}" class="btn btn-sm btn-brand mt-auto">Buka Resep</a>
                                </div>
                            </div>
                        `;
                    }).join('');
                    compareModal.show();
                });
            }

            // 9. Smart Business Advisor (Budget Filter & BEP 30-Day Cashflow Chart)
            const budgetIn = document.getElementById('adv-budget-range');
            const timeIn = document.getElementById('adv-time-range');
            const renderAdvisorList = () => {
                if (!budgetIn || !timeIn) return;
                const maxBudget = Number(budgetIn.value);
                const maxTime = Number(timeIn.value);
                document.getElementById('adv-budget-val').textContent = formatRp(maxBudget);
                document.getElementById('adv-time-val').textContent = `${maxTime} menit`;

                const matches = catalog
                    .filter((r) => r.cost <= maxBudget && r.time <= maxTime)
                    .sort((a, b) => a.cost - b.cost);

                document.getElementById('adv-match-count').textContent = `${matches.length} resep cocok dengan targetmu:`;
                const wrap = document.getElementById('adv-results');
                if (!matches.length) {
                    wrap.innerHTML = `<div class="sim-metric-box text-center small" style="color:var(--text-muted)">Tidak ada menu di halaman ini dengan budget & waktu tersebut. Coba naikkan slider.</div>`;
                    return;
                }
                wrap.innerHTML = matches.map((r) => `
                    <a href="${r.url}" class="sim-metric-box d-flex justify-content-between align-items-center text-decoration-none">
                        <div>
                            <div class="fw-semibold small text-white">${r.title}</div>
                            <div style="font-size:.72rem;color:var(--text-muted)">${r.category} • ${r.time} mnt</div>
                        </div>
                        <span class="fw-bold small" style="color:var(--accent-green)">${formatRp(r.cost)}</span>
                    </a>
                `).join('');
            };
            budgetIn?.addEventListener('input', renderAdvisorList);
            timeIn?.addEventListener('input', renderAdvisorList);
            renderAdvisorList();

            // BEP Projection & SVG Cashflow Bar Chart
            const bepCap = document.getElementById('bep-capital');
            const bepProf = document.getElementById('bep-profit-unit');
            const bepQty = document.getElementById('bep-daily-qty');
            const renderBep = () => {
                if (!bepCap || !bepProf || !bepQty) return;
                const capital = Math.max(10000, Number(bepCap.value) || 1500000);
                const profitUnit = Math.max(100, Number(bepProf.value) || 7000);
                const qty = Math.max(1, Number(bepQty.value) || 25);

                const dailyProfit = profitUnit * qty;
                const portionsNeeded = Math.ceil(capital / profitUnit);
                const daysNeeded = Math.ceil(capital / dailyProfit);

                document.getElementById('bep-days').textContent = `${daysNeeded} hari`;
                document.getElementById('bep-portions').textContent = `${portionsNeeded} porsi`;

                const svg = document.getElementById('bep-chart-svg');
                if (!svg) return;
                const weeks = [7, 14, 21, 30];
                const vals = weeks.map((d) => dailyProfit * d - capital);
                const maxAbs = Math.max(capital, ...vals.map((v) => Math.abs(v)), 1);
                const baselineY = 75;

                svg.innerHTML = `
                    <line x1="10" y1="${baselineY}" x2="310" y2="${baselineY}" stroke="rgba(255,255,255,0.2)" stroke-dasharray="3 3"/>
                    ${weeks.map((d, idx) => {
                        const val = vals[idx];
                        const h = Math.max(6, (Math.abs(val) / maxAbs) * 54);
                        const x = 35 + idx * 70;
                        const y = val >= 0 ? baselineY - h : baselineY;
                        const color = val >= 0 ? 'var(--accent-green)' : 'var(--accent-orange)';
                        return `
                            <rect x="${x}" y="${y}" width="36" height="${h}" rx="6" fill="${color}" opacity="0.88"></rect>
                            <text x="${x + 18}" y="124" text-anchor="middle" fill="rgba(255,255,255,0.55)" font-size="10">Hr ${d}</text>
                            <text x="${x + 18}" y="${val >= 0 ? y - 5 : y + h + 12}" text-anchor="middle" fill="#fff" font-size="9">${val >= 0 ? '+' : ''}${Math.round(val / 1000)}rb</text>
                        `;
                    }).join('')}
                `;
            };
            [bepCap, bepProf, bepQty].forEach((el) => el?.addEventListener('input', renderBep));
            renderBep();

            refreshFavorites();
        })();
    </script>
@endpush
