<!doctype html>
<html lang="id" data-bs-theme="dark" data-vibe="sunset" class="{{ request()->routeIs('recipes.index') ? 'recipe-index-page recipe-brand-page' : (request()->routeIs('recipes.show') ? 'recipe-show-page recipe-brand-page' : (request()->routeIs('register') || request()->routeIs('umkm.recipes.create') || request()->routeIs('admin.recipes.create') || request()->routeIs('admin.recipes.edit') ? 'recipe-brand-page' : '')) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="RacikUsaha membantu kamu menemukan resep, menghitung modal, dan mengembangkan usaha kuliner.">
    <title>@yield('title', 'RacikUsaha')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        (() => {
            const savedVibe = localStorage.getItem('racikusaha-vibe');
            if (savedVibe && ['sunset', 'cyber', 'emerald', 'royal'].includes(savedVibe)) {
                document.documentElement.setAttribute('data-vibe', savedVibe);
            }
        })();
    </script>
    <style>
        /* ══════════════════════════════════════════════════════════════════════
           RACIKUSAHA — HYPER-MODERN FUTURISTIC CULINARY STUDIO DESIGN SYSTEM
           ══════════════════════════════════════════════════════════════════════ */

        :root, [data-vibe="sunset"] {
            --bg-primary: #050712;
            --bg-secondary: #0b1022;
            --bg-card: rgba(15, 20, 38, 0.62);
            --bg-card-hover: rgba(22, 29, 54, 0.78);
            --glass: rgba(255, 255, 255, 0.055);
            --glass-border: rgba(255, 255, 255, 0.12);
            --glass-strong: rgba(255, 255, 255, 0.11);
            --accent-orange: #ff7a3d;
            --accent-secondary: #ff4e26;
            --accent-amber: #ffb347;
            --accent-orange-glow: rgba(255, 122, 61, 0.38);
            --accent-green: #34d399;
            --accent-green-glow: rgba(52, 211, 153, 0.3);
            --accent-purple: #a78bfa;
            --accent-purple-glow: rgba(167, 139, 250, 0.28);
            --accent-cyan: #22d3ee;
            --aurora-1: rgba(167, 139, 250, 0.44);
            --aurora-2: rgba(255, 122, 61, 0.36);
            --aurora-3: rgba(52, 211, 153, 0.32);
            --text-primary: #f8fafc;
            --text-secondary: rgba(241, 245, 249, 0.74);
            --text-muted: rgba(241, 245, 249, 0.50);
            --line: rgba(255, 255, 255, 0.09);
            --radius-sm: 12px;
            --radius-md: 18px;
            --radius-lg: 24px;
            --radius-xl: 32px;

            --bs-body-bg: var(--bg-primary);
            --bs-body-color: var(--text-primary);
            --bs-heading-color: #ffffff;
            --bs-secondary-color: var(--text-secondary);
            --bs-border-color: var(--line);
            --bs-card-bg: var(--bg-card);
            --bs-card-border-color: var(--glass-border);
        }

        [data-vibe="cyber"] {
            --bg-primary: #030714;
            --bg-secondary: #081226;
            --bg-card: rgba(10, 20, 42, 0.65);
            --bg-card-hover: rgba(16, 30, 60, 0.8);
            --accent-orange: #22d3ee;
            --accent-secondary: #3b82f6;
            --accent-amber: #7dd3fc;
            --accent-orange-glow: rgba(34, 211, 238, 0.4);
            --accent-green: #34d399;
            --accent-purple: #c084fc;
            --aurora-1: rgba(59, 130, 246, 0.46);
            --aurora-2: rgba(34, 211, 238, 0.38);
            --aurora-3: rgba(192, 132, 252, 0.34);
        }

        [data-vibe="emerald"] {
            --bg-primary: #030e0b;
            --bg-secondary: #081c16;
            --bg-card: rgba(10, 28, 22, 0.65);
            --bg-card-hover: rgba(16, 40, 32, 0.8);
            --accent-orange: #10b981;
            --accent-secondary: #059669;
            --accent-amber: #6ee7b7;
            --accent-orange-glow: rgba(16, 185, 129, 0.4);
            --accent-green: #34d399;
            --accent-purple: #22d3ee;
            --aurora-1: rgba(16, 185, 129, 0.44);
            --aurora-2: rgba(34, 211, 238, 0.34);
            --aurora-3: rgba(163, 230, 53, 0.24);
        }

        [data-vibe="royal"] {
            --bg-primary: #090512;
            --bg-secondary: #140b24;
            --bg-card: rgba(24, 14, 40, 0.65);
            --bg-card-hover: rgba(34, 20, 56, 0.82);
            --accent-orange: #f59e0b;
            --accent-secondary: #d97706;
            --accent-amber: #fde047;
            --accent-orange-glow: rgba(245, 158, 11, 0.42);
            --accent-green: #34d399;
            --accent-purple: #f472b6;
            --aurora-1: rgba(244, 114, 182, 0.38);
            --aurora-2: rgba(245, 158, 11, 0.35);
            --aurora-3: rgba(139, 92, 246, 0.36);
        }

        html.recipe-brand-page {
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

        * { box-sizing: border-box; }

        html {
            background: var(--bg-primary);
            transition: background 0.5s ease;
        }

        body {
            background: transparent;
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, system-ui, sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
            position: relative;
        }

        /* ── HYPER-DEPTH MULTI-LAYERED ANIMATED BACKGROUND ── */
        .cosmic-backdrop {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
            background:
                radial-gradient(ellipse 90% 65% at 15% 0%, var(--aurora-1), transparent 62%),
                radial-gradient(ellipse 80% 58% at 88% 12%, var(--aurora-2), transparent 60%),
                radial-gradient(ellipse 75% 60% at 50% 100%, var(--aurora-3), transparent 62%),
                linear-gradient(180deg, var(--bg-primary) 0%, var(--bg-secondary) 55%, var(--bg-primary) 100%);
            transition: background 0.6s ease;
        }

        .aurora-wave {
            position: absolute;
            border-radius: 50%;
            filter: blur(95px);
            opacity: 0.48;
            mix-blend-mode: screen;
            will-change: transform;
        }

        .aurora-wave-1 {
            width: 56vw; height: 42vw;
            max-width: 760px; max-height: 560px;
            top: -12%; left: -10%;
            background: radial-gradient(circle, var(--aurora-1), transparent 72%);
            animation: aurora-drift-1 22s ease-in-out infinite alternate;
        }

        .aurora-wave-2 {
            width: 50vw; height: 46vw;
            max-width: 680px; max-height: 620px;
            top: 12%; right: -12%;
            background: radial-gradient(circle, var(--aurora-2), transparent 72%);
            animation: aurora-drift-2 26s ease-in-out infinite alternate;
        }

        .aurora-wave-3 {
            width: 54vw; height: 40vw;
            max-width: 720px; max-height: 520px;
            bottom: -16%; left: 22%;
            background: radial-gradient(circle, var(--aurora-3), transparent 72%);
            animation: aurora-drift-3 24s ease-in-out infinite alternate;
        }

        /* Subtle rotating cosmic orbital ring */
        .orbital-ring {
            position: absolute;
            top: 50%; left: 50%;
            width: min(92vw, 960px);
            aspect-ratio: 1;
            border-radius: 50%;
            border: 1px dashed rgba(255, 255, 255, 0.045);
            transform: translate(-50%, -50%);
            animation: slowSpin 90s linear infinite;
        }

        .orbital-ring::after {
            content: '';
            position: absolute;
            top: -4px; left: 50%;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--accent-orange);
            box-shadow: 0 0 18px var(--accent-orange);
        }

        @keyframes slowSpin {
            from { transform: translate(-50%, -50%) rotate(0deg); }
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        @keyframes aurora-drift-1 {
            0% { transform: translate3d(0, 0, 0) scale(1) rotate(0deg); }
            100% { transform: translate3d(8vw, 6vh, 0) scale(1.16) rotate(14deg); }
        }
        @keyframes aurora-drift-2 {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-8vw, 8vh, 0) scale(1.18); }
        }
        @keyframes aurora-drift-3 {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(-6vw, -7vh, 0) scale(1.14); }
        }

        /* Dual Tech Grid + Perspective Cyber Horizon */
        .tech-grid-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
                linear-gradient(rgba(255, 255, 255, 0.022) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.022) 1px, transparent 1px);
            background-size: 44px 44px, 44px 44px, 44px 44px;
            mask-image: radial-gradient(ellipse 88% 76% at 50% 35%, #000 32%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 88% 76% at 50% 35%, #000 32%, transparent 100%);
        }

        .perspective-floor {
            position: fixed;
            left: -20%; right: -20%; bottom: -8%;
            height: 36vh;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 56px 56px;
            transform: perspective(480px) rotateX(68deg);
            transform-origin: bottom center;
            mask-image: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent 90%);
            -webkit-mask-image: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent 90%);
        }

        /* Cursor spotlight aura */
        .cursor-spotlight {
            position: fixed;
            width: 560px;
            height: 560px;
            border-radius: 50%;
            pointer-events: none;
            z-index: -1;
            background: radial-gradient(circle, var(--accent-orange-glow), transparent 68%);
            opacity: 0;
            transform: translate3d(-50%, -50%, 0);
            transition: opacity 0.3s ease;
            filter: blur(20px);
        }

        #particles-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        /* ── TOP SCROLL PROGRESS BAR ── */
        .scroll-progress-bar {
            position: fixed;
            top: 0; left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--accent-orange), var(--accent-amber), var(--accent-green), var(--accent-cyan));
            z-index: 1070;
            box-shadow: 0 0 14px var(--accent-orange-glow);
            transition: width 0.08s linear;
        }

        h1, h2, h3, h4, .serif {
            font-family: 'Playfair Display', serif;
            color: var(--text-primary);
        }

        a { text-decoration: none; color: inherit; }

        /* ── NAVBAR ── */
        .navbar {
            background: rgba(6, 9, 20, 0.72);
            backdrop-filter: blur(24px) saturate(1.9);
            -webkit-backdrop-filter: blur(24px) saturate(1.9);
            border-bottom: 1px solid var(--glass-border);
            padding: 11px 0;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .ai-fab,
        #advisorOffcanvas {
            display: none !important;
        }

        .navbar-brand {
            color: #fff !important;
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            font-size: 1.22rem;
            letter-spacing: .04em;
            display: flex;
            align-items: center;
            gap: .55rem;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 4px 20px var(--accent-orange-glow);
        }

        /* Live Vibe Theme Switcher Dots */
        .vibe-switcher {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.055);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .vibe-dot {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 2px solid transparent;
            padding: 0;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s, box-shadow 0.2s;
        }

        .vibe-dot:hover { transform: scale(1.2); }
        .vibe-dot.active { border-color: #fff; transform: scale(1.15); box-shadow: 0 0 10px rgba(255,255,255,0.5); }
        .vibe-dot[data-set-vibe="sunset"] { background: linear-gradient(135deg, #ff7a3d, #a78bfa); }
        .vibe-dot[data-set-vibe="cyber"] { background: linear-gradient(135deg, #22d3ee, #3b82f6); }
        .vibe-dot[data-set-vibe="emerald"] { background: linear-gradient(135deg, #10b981, #22d3ee); }
        .vibe-dot[data-set-vibe="royal"] { background: linear-gradient(135deg, #f59e0b, #f472b6); }

        .cmd-trigger-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 12px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-secondary);
            font-size: .82rem;
            font-weight: 500;
            transition: all .2s ease;
        }

        .cmd-trigger-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--accent-orange);
            color: #fff;
        }

        .cmd-kbd {
            padding: 2px 6px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            font-size: .7rem;
            font-weight: 600;
            color: var(--accent-amber);
        }

        /* ── BUTTONS ── */
        .btn-brand {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            color: #fff;
            border: 0;
            font-weight: 600;
            border-radius: var(--radius-sm);
            box-shadow: 0 6px 24px var(--accent-orange-glow);
            transition: transform .2s, box-shadow .2s;
        }

        .btn-brand:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 36px var(--accent-orange-glow);
            color: #fff;
        }

        .btn-soft {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
            border: 1px solid var(--glass-border);
            font-weight: 600;
            border-radius: var(--radius-sm);
            backdrop-filter: blur(10px);
            transition: all .2s;
        }

        .btn-soft:hover, .btn-soft.is-active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            border-color: var(--accent-orange);
        }

        /* ── HERO ── */
        .hero {
            position: relative;
            border-radius: var(--radius-xl);
            color: #fff;
            padding: 48px clamp(24px, 5vw, 56px);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background:
                radial-gradient(ellipse at 85% 15%, var(--aurora-2), transparent 55%),
                radial-gradient(ellipse at 12% 88%, var(--aurora-3), transparent 50%),
                radial-gradient(ellipse at 50% 45%, var(--aurora-1), transparent 65%),
                linear-gradient(135deg, rgba(14, 19, 38, 0.90), rgba(8, 11, 24, 0.94));
            box-shadow: 0 28px 90px rgba(0, 0, 0, 0.56), inset 0 1px rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(24px);
        }

        .hero p { color: rgba(241, 245, 249, 0.78); max-width: 590px; }

        .eyebrow {
            color: var(--accent-orange);
            font-family: 'Inter', sans-serif;
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        .section-title { color: var(--text-primary); }

        /* ── CARDS ── */
        .food-card {
            background: var(--bg-card);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 36px rgba(0, 0, 0, 0.36);
            overflow: hidden;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
            backdrop-filter: blur(16px);
        }

        .food-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 56px rgba(0, 0, 0, 0.54);
            border-color: rgba(255, 255, 255, 0.24);
        }

        .food-photo { height: 220px; width: 100%; object-fit: cover; }

        .food-placeholder {
            height: 220px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(167, 139, 250, 0.16), rgba(255, 122, 61, 0.12));
            color: var(--accent-orange);
            font-size: 3rem;
        }

        .category {
            color: var(--accent-orange);
            font-family: 'Inter', sans-serif;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            font-weight: 700;
        }

        .muted { color: var(--text-secondary); }
        .price { color: var(--accent-green); font-weight: 700; }

        .icon-bubble {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.04));
            border: 1px solid var(--glass-border);
            color: var(--accent-orange);
        }

        .detail-image {
            max-height: 480px;
            width: 100%;
            object-fit: cover;
            border-radius: var(--radius-lg);
        }

        .step-number {
            min-width: 34px; height: 34px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            color: #fff;
            font-weight: 700;
            box-shadow: 0 4px 16px var(--accent-orange-glow);
        }

        .category-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            padding: 9px 16px;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: .85rem;
            transition: all .25s ease;
            backdrop-filter: blur(10px);
        }

        .category-chip:hover {
            border-color: var(--accent-orange);
            background: rgba(255, 255, 255, 0.09);
            color: #fff;
            transform: translateY(-2px);
        }

        .category-chip.active {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            color: #fff;
            border-color: transparent;
            box-shadow: 0 6px 24px var(--accent-orange-glow);
        }

        /* ── FORMS & MODALS ── */
        .form-control, .form-select {
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-sm);
            background-color: rgba(255, 255, 255, 0.06);
            color: var(--text-primary);
            transition: all .25s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--accent-orange);
            background-color: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 0 .2rem var(--accent-orange-glow);
            color: var(--text-primary);
        }

        .form-control::placeholder { color: var(--text-muted); }
        .form-label { color: var(--text-secondary); font-size: .9rem; }
        .form-select option { background: #101528; color: #f8fafc; }

        .card {
            --bs-card-bg: var(--bg-card);
            --bs-card-border-color: var(--glass-border);
            border-radius: var(--radius-lg);
            backdrop-filter: blur(12px);
        }

        .modal-content {
            background: rgba(11, 15, 30, 0.94);
            backdrop-filter: blur(30px) saturate(1.7);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: var(--radius-lg);
            box-shadow: 0 32px 110px rgba(0, 0, 0, 0.78);
            color: var(--text-primary);
        }

        .offcanvas {
            background: rgba(10, 14, 28, 0.94);
            backdrop-filter: blur(30px) saturate(1.7);
            border-left: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--text-primary);
        }

        /* ── PAGINATION ── */
        .pagination { gap: 6px; }
        .pagination .page-link {
            border: 1px solid var(--glass-border);
            border-radius: 10px !important;
            color: var(--text-secondary);
            background: var(--glass);
            backdrop-filter: blur(10px);
        }
        .pagination .page-link:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }
        .pagination .active .page-link {
            background: linear-gradient(135deg, var(--accent-orange), var(--accent-secondary));
            border-color: transparent;
            color: #fff;
        }

        /* ── FOOTER ── */
        footer {
            color: var(--text-muted);
            border-top: 1px solid var(--line);
            background: rgba(5, 7, 18, 0.85);
            backdrop-filter: blur(14px);
        }

        /* ── TOAST STACK ── */
        .toast-stack {
            position: fixed;
            top: 78px;
            right: 24px;
            z-index: 1090;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }

        .racik-toast {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 14px;
            background: rgba(14, 19, 38, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 18px 46px rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(22px);
            color: #fff;
            font-size: .88rem;
            font-weight: 500;
            pointer-events: auto;
            animation: toastIn .3s cubic-bezier(.2,.8,.2,1) both;
        }

        @keyframes toastIn {
            from { opacity: 0; transform: translateY(14px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── SCROLLBAR & SELECTION ── */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.16); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.28); }
        ::selection { background: var(--accent-orange); color: #fff; }

        /* ── NAVBAR SEARCH ── */
        .navbar-brand {
            margin-right: 16px;
        }

        .navbar-actions {
            min-width: 0;
            margin-left: auto;
            gap: 10px !important;
        }

        .navbar-search {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: 4px;
            margin-right: 2px;
            padding: 4px 10px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.035);
        }

        .navbar-search .form-control,
        .navbar-search .form-select {
            height: 38px;
            padding: 6px 11px;
            border-radius: 10px;
            font-size: .82rem;
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.14);
            color: #fff;
        }

        .navbar-search .form-control { width: 170px; }
        .navbar-search .form-select { width: 135px; }
        .navbar-search .btn { height: 38px; padding: 6px 13px; border-radius: 10px; font-size: .82rem; white-space: nowrap; }

        .navbar-profile-name {
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            padding: 0 12px;
            border-left: 1px solid rgba(255, 255, 255, 0.10);
            border-right: 1px solid rgba(255, 255, 255, 0.10);
        }

        @media (min-width: 768px) {
            .navbar-actions {
                flex-wrap: nowrap !important;
            }
        }

        @media (max-width: 767px) {
            .hero { padding: 34px 20px; border-radius: var(--radius-lg); }
            .hero h1 { font-size: 2.35rem; }
            .navbar .container { flex-wrap: wrap; gap: 10px; }
            .navbar-actions { width: 100%; justify-content: flex-start !important; flex-wrap: wrap; }
            .navbar-search { order: 3; width: 100%; margin: 4px 0 0; }
            .navbar-search .form-control, .navbar-search .form-select { flex: 1; width: auto; }
            .navbar-search .btn { flex: 0 0 auto; }
            .navbar-profile-name { border: 0; padding: 0; }
            .toast-stack { right: 14px; left: 14px; bottom: 14px; }
        }

        .fade-up {
            animation: gentleEnter .6s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes gentleEnter {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .aurora-wave, .orbital-ring, .fade-up { animation: none !important; }
        }

        html.recipe-brand-page { background: #171827; }
        body.recipe-brand-page {
            background: #171827;
            color: #f7f7fb;
        }
        body.recipe-brand-page .cosmic-backdrop,
        body.recipe-brand-page .tech-grid-overlay,
        body.recipe-brand-page .perspective-floor,
        body.recipe-brand-page .cursor-spotlight,
        body.recipe-brand-page #particles-bg {
            display: none !important;
        }
        body.recipe-brand-page .navbar {
            background: #171827;
            border-bottom: 1px solid rgba(255,255,255,.08);
            box-shadow: none;
            backdrop-filter: none;
        }
        body.recipe-brand-page .navbar-brand { color: #fff !important; }
        body.recipe-brand-page .brand-mark {
            background: transparent;
            box-shadow: none;
            color: #ff9a68;
        }
        body.recipe-brand-page .vibe-switcher { display: none !important; }
        body.recipe-brand-page footer {
            color: #9294a5;
            border-color: rgba(255,255,255,.1);
            background: #171827;
            backdrop-filter: none;
        }
        body.recipe-brand-page .modal-content,
        body.recipe-brand-page .offcanvas {
            background: #1e2030;
            border-color: rgba(255,255,255,.1);
            color: #f7f7fb;
            backdrop-filter: none;
            box-shadow: 0 24px 60px rgba(0,0,0,.35);
        }
        body.recipe-brand-page .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }
    </style>
    @stack('styles')
</head>
<body class="{{ request()->routeIs('login') ? 'auth-page' : '' }} {{ request()->routeIs('recipes.index') ? 'recipe-index-page recipe-brand-page' : (request()->routeIs('recipes.show') ? 'recipe-show-page recipe-brand-page' : (request()->routeIs('register') || request()->routeIs('umkm.recipes.create') || request()->routeIs('admin.recipes.create') || request()->routeIs('admin.recipes.edit') ? 'recipe-brand-page' : '')) }}">
    <div class="scroll-progress-bar" id="scroll-progress-bar"></div>

    <!-- Hyper-Depth Multi-Layered Cosmic Background -->
    <div class="cosmic-backdrop" aria-hidden="true">
        <div class="aurora-wave aurora-wave-1"></div>
        <div class="aurora-wave aurora-wave-2"></div>
        <div class="aurora-wave aurora-wave-3"></div>
        <div class="orbital-ring"></div>
    </div>
    <div class="tech-grid-overlay" aria-hidden="true"></div>
    <div class="perspective-floor" aria-hidden="true"></div>
    <div class="cursor-spotlight" id="cursor-spotlight" aria-hidden="true"></div>
    <canvas id="particles-bg" aria-hidden="true"></canvas>

    @unless (request()->routeIs('login'))
    <nav class="navbar">
        <div class="container d-flex align-items-center justify-content-between gap-2">
            <a class="navbar-brand" href="{{ route('recipes.index') }}">
                <span class="brand-mark"><i class="bi bi-stars"></i></span>
                <span>RACIKUSAHA</span>
            </a>

            <div class="d-flex gap-2 align-items-center flex-wrap justify-content-end navbar-actions">
                <!-- Live Atmosphere Theme Switcher -->
                <div class="vibe-switcher" title="Ganti Atmosfer Tema">
                    <button type="button" class="vibe-dot" data-set-vibe="sunset" aria-label="Tema Cosmic Ember"></button>
                    <button type="button" class="vibe-dot" data-set-vibe="cyber" aria-label="Tema Neon Cyber"></button>
                    <button type="button" class="vibe-dot" data-set-vibe="emerald" aria-label="Tema Bio Emerald"></button>
                    <button type="button" class="vibe-dot" data-set-vibe="royal" aria-label="Tema Royal Gold"></button>
                </div>

                <button type="button" class="cmd-trigger-btn d-none d-sm-inline-flex" data-bs-toggle="modal" data-bs-target="#commandPaletteModal">
                    <i class="bi bi-command"></i>
                    <span>Cari Cepat</span>
                    <span class="cmd-kbd">Ctrl K</span>
                </button>

                @if (request()->routeIs('recipes.index') && isset($categories))
                    <form class="navbar-search" method="GET" action="{{ route('recipes.index') }}">
                        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari resep..." aria-label="Cari resep">
                        <select class="form-select" name="category" aria-label="Pilih kategori">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-brand" type="submit"><i class="bi bi-search"></i><span class="d-none d-xl-inline ms-1">Cari</span></button>
                    </form>
                @endif

                @auth
                    @if(auth()->user()->hasRole('admin'))
                        <a class="btn btn-sm btn-brand rounded-pill px-3 text-nowrap" href="{{ route('admin.recipes.create') }}"><i class="bi bi-plus-lg me-1"></i>Buat Resep</a>
                    @elseif(auth()->user()->hasRole('umkm'))
                        <a class="btn btn-sm btn-soft rounded-pill px-3 text-nowrap" href="{{ route('umkm.recipes.create') }}"><i class="bi bi-plus-lg me-1"></i>Bagikan Resep</a>
                    @endif
                    <span class="text-white small d-none d-lg-inline navbar-profile-name" style="opacity:.8">Hai, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button class="btn btn-sm btn-soft rounded-pill px-3">Keluar</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-brand rounded-pill px-3" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>
    @endunless

    <main class="{{ request()->routeIs('login') ? 'auth-main' : 'container py-4 py-md-5' }}">
        @if (session('success') && !request()->routeIs('login'))
            <div class="alert border-0 shadow-sm d-flex align-items-center gap-2" style="background: rgba(52,211,153,.14); color: var(--accent-green); border: 1px solid rgba(52,211,153,.25) !important;">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any() && !request()->routeIs('login'))
            <div class="alert border-0 shadow-sm d-flex align-items-center gap-2" style="background: rgba(255,100,100,.14); color: #ff8585; border: 1px solid rgba(255,100,100,.25) !important;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif
        @yield('content')
    </main>

    @unless (request()->routeIs('login'))
    <footer class="py-4 mt-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
            <span>© {{ date('Y') }} <strong style="color: var(--accent-orange)">RacikUsaha</strong> — Studio Resep & Peluang Kuliner</span>
            <span class="d-flex align-items-center gap-3">
                <span>Tekan <kbd class="cmd-kbd">Ctrl+K</kbd> untuk navigasi cepat</span>
                <span>✦</span>
            </span>
        </div>
    </footer>
    @endunless

    <!-- Global Command Palette Modal (Ctrl+K) -->
    <div class="modal fade" id="commandPaletteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden">
                <div class="p-3 border-bottom" style="border-color: var(--line) !important;">
                    <form action="{{ route('recipes.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <i class="bi bi-search fs-5" style="color: var(--accent-orange)"></i>
                        <input
                            type="text"
                            name="q"
                            id="cmd-search-input"
                            class="form-control border-0 bg-transparent shadow-none"
                            placeholder="Ketik nama resep lalu tekan Enter..."
                            autocomplete="off"
                        >
                        <button type="submit" class="btn btn-sm btn-brand px-3">Cari</button>
                    </form>
                </div>
                <div class="p-3">
                    <div class="eyebrow mb-2" style="font-size: .68rem;">Aksi & Tema Cepat</div>
                    <div class="d-grid gap-2 mb-3">
                        <a href="{{ route('recipes.index') }}" class="btn btn-soft text-start d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-grid-fill me-2" style="color: var(--accent-orange)"></i>Jelajahi Semua Resep</span>
                            <i class="bi bi-arrow-right small"></i>
                        </a>
                        <a href="{{ route('recipes.index', ['sort' => 'cost']) }}" class="btn btn-soft text-start d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-coin me-2" style="color: var(--accent-green)"></i>Urutkan Modal Termurah</span>
                            <i class="bi bi-arrow-right small"></i>
                        </a>
                        @auth
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.recipes.create') }}" class="btn btn-soft text-start d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-plus-circle me-2" style="color: var(--accent-purple)"></i>Buat Resep Baru (Admin)</span>
                                    <i class="bi bi-arrow-right small"></i>
                                </a>
                            @elseif(auth()->user()->hasRole('umkm'))
                                <a href="{{ route('umkm.recipes.create') }}" class="btn btn-soft text-start d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-plus-circle me-2" style="color: var(--accent-purple)"></i>Bagikan Resep UMKM</span>
                                    <i class="bi bi-arrow-right small"></i>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-soft text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-box-arrow-in-right me-2" style="color: var(--accent-cyan)"></i>Masuk ke Akun</span>
                                <i class="bi bi-arrow-right small"></i>
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-soft text-start d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-person-plus me-2" style="color: var(--accent-purple)"></i>Daftar Akun Baru</span>
                                <i class="bi bi-arrow-right small"></i>
                            </a>
                        @endauth
                    </div>
                    <div class="d-flex justify-content-between align-items-center small pt-2 border-top" style="border-color: var(--line) !important;">
                        <span style="color: var(--text-muted)">Ganti Atmosfer:</span>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-set-vibe="sunset">Cosmic</button>
                            <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-set-vibe="cyber">Cyber</button>
                            <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-set-vibe="emerald">Emerald</button>
                            <button type="button" class="btn btn-xs btn-soft py-1 px-2" style="font-size:.72rem" data-set-vibe="royal">Royal</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Toast Stack -->
    <div class="toast-stack" id="toast-stack" aria-live="polite"></div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.racikToast = (message, icon = 'bi-stars', accent = 'var(--accent-orange)') => {
            const stack = document.getElementById('toast-stack');
            if (!stack) return;
            const toast = document.createElement('div');
            toast.className = 'racik-toast';
            toast.innerHTML = `<i class="bi ${icon}" style="color:${accent};font-size:1.1rem"></i><span>${message}</span>`;
            stack.appendChild(toast);
            setTimeout(() => {
                toast.style.transition = 'opacity .3s ease, transform .3s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(8px)';
                setTimeout(() => toast.remove(), 300);
            }, 3200);
        };

        // Vibe Theme Switcher Engine
        (() => {
            const vibeNames = {
                sunset: 'Cosmic Ember',
                cyber: 'Neon Cyber',
                emerald: 'Bio Emerald',
                royal: 'Royal Gold'
            };
            const applyVibe = (vibe, notify = false) => {
                document.documentElement.setAttribute('data-vibe', vibe);
                localStorage.setItem('racikusaha-vibe', vibe);
                document.querySelectorAll('.vibe-dot').forEach((dot) => {
                    dot.classList.toggle('active', dot.dataset.setVibe === vibe);
                });
                window.dispatchEvent(new CustomEvent('racik-vibe-changed', { detail: vibe }));
                if (notify) window.racikToast?.(`Tema diubah ke ${vibeNames[vibe] || vibe}`, 'bi-palette-fill', 'var(--accent-orange)');
            };

            const current = document.documentElement.getAttribute('data-vibe') || 'sunset';
            applyVibe(current, false);

            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-set-vibe]');
                if (btn) applyVibe(btn.dataset.setVibe, true);
            });
        })();

        // Top Scroll Progress Bar
        (() => {
            const bar = document.getElementById('scroll-progress-bar');
            if (!bar) return;
            window.addEventListener('scroll', () => {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                bar.style.width = max > 0 ? `${(window.scrollY / max) * 100}%` : '0%';
            }, { passive: true });
        })();

        // Cursor Spotlight + Interactive Constellation & Click Spark Bursts
        (() => {
            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const spotlight = document.getElementById('cursor-spotlight');
            const canvas = document.getElementById('particles-bg');
            const mouse = { x: null, y: null, active: false };

            window.addEventListener('mousemove', (e) => {
                mouse.x = e.clientX;
                mouse.y = e.clientY;
                mouse.active = true;
                if (spotlight) {
                    spotlight.style.opacity = '0.9';
                    spotlight.style.left = e.clientX + 'px';
                    spotlight.style.top = e.clientY + 'px';
                }
            }, { passive: true });

            window.addEventListener('mouseleave', () => {
                mouse.active = false;
                if (spotlight) spotlight.style.opacity = '0';
            });

            if (!canvas || reduced) return;
            const ctx = canvas.getContext('2d');
            let particles = [];
            let bursts = [];

            const vibePalettes = {
                sunset: ['rgba(255,122,61,', 'rgba(52,211,153,', 'rgba(167,139,250,', 'rgba(255,179,71,'],
                cyber: ['rgba(34,211,238,', 'rgba(59,130,246,', 'rgba(192,132,252,', 'rgba(125,211,252,'],
                emerald: ['rgba(16,185,129,', 'rgba(52,211,153,', 'rgba(34,211,238,', 'rgba(163,230,53,'],
                royal: ['rgba(245,158,11,', 'rgba(244,114,182,', 'rgba(139,92,246,', 'rgba(253,224,71,']
            };

            const getPalette = () => vibePalettes[document.documentElement.getAttribute('data-vibe') || 'sunset'] || vibePalettes.sunset;

            window.addEventListener('racik-vibe-changed', () => {
                const pal = getPalette();
                particles.forEach((p, idx) => { p.color = pal[idx % pal.length]; });
            });

            // Subtle click energy ripple + sparks
            window.addEventListener('click', (e) => {
                const pal = getPalette();
                bursts.push({ x: e.clientX, y: e.clientY, r: 4, alpha: 0.45, color: pal[0] });
                for (let k = 0; k < 6; k++) {
                    const angle = (Math.PI * 2 * k) / 6 + Math.random() * 0.4;
                    const speed = 1.4 + Math.random() * 1.6;
                    bursts.push({
                        spark: true,
                        x: e.clientX,
                        y: e.clientY,
                        vx: Math.cos(angle) * speed,
                        vy: Math.sin(angle) * speed,
                        alpha: 0.75,
                        color: pal[k % pal.length]
                    });
                }
            }, { passive: true });

            function resize() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }

            function createParticles() {
                particles = [];
                const pal = getPalette();
                const count = Math.min(76, Math.max(30, Math.floor(window.innerWidth / 20)));
                for (let i = 0; i < count; i++) {
                    particles.push({
                        x: Math.random() * canvas.width,
                        y: Math.random() * canvas.height,
                        size: Math.random() * 2.3 + 0.8,
                        vx: (Math.random() - 0.5) * 0.36,
                        vy: (Math.random() - 0.5) * 0.36,
                        color: pal[i % pal.length],
                        opacity: Math.random() * 0.5 + 0.22,
                        phase: Math.random() * Math.PI * 2,
                    });
                }
            }

            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                for (let i = 0; i < particles.length; i++) {
                    const p = particles[i];
                    p.x += p.vx;
                    p.y += p.vy;
                    p.phase += 0.016;

                    if (mouse.active && mouse.x !== null) {
                        const dx = mouse.x - p.x;
                        const dy = mouse.y - p.y;
                        const dist = Math.hypot(dx, dy);
                        if (dist < 180 && dist > 1) {
                            p.x += (dx / dist) * 0.26;
                            p.y += (dy / dist) * 0.26;
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(mouse.x, mouse.y);
                            ctx.strokeStyle = `${p.color}${0.22 * (1 - dist / 180)})`;
                            ctx.lineWidth = 0.85;
                            ctx.stroke();
                        }
                    }

                    if (p.x < 0) p.x = canvas.width;
                    if (p.x > canvas.width) p.x = 0;
                    if (p.y < 0) p.y = canvas.height;
                    if (p.y > canvas.height) p.y = 0;

                    const alpha = Math.max(0.08, p.opacity + Math.sin(p.phase) * 0.16);
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                    ctx.fillStyle = p.color + alpha + ')';
                    ctx.fill();

                    for (let j = i + 1; j < particles.length; j++) {
                        const q = particles[j];
                        const dist = Math.hypot(p.x - q.x, p.y - q.y);
                        if (dist < 118) {
                            ctx.beginPath();
                            ctx.moveTo(p.x, p.y);
                            ctx.lineTo(q.x, q.y);
                            ctx.strokeStyle = `rgba(255, 255, 255, ${0.05 * (1 - dist / 118)})`;
                            ctx.lineWidth = 0.6;
                            ctx.stroke();
                        }
                    }
                }

                // Render click bursts
                for (let b = bursts.length - 1; b >= 0; b--) {
                    const item = bursts[b];
                    if (item.spark) {
                        item.x += item.vx;
                        item.y += item.vy;
                        item.alpha -= 0.028;
                        if (item.alpha <= 0) { bursts.splice(b, 1); continue; }
                        ctx.beginPath();
                        ctx.arc(item.x, item.y, 1.8, 0, Math.PI * 2);
                        ctx.fillStyle = item.color + item.alpha + ')';
                        ctx.fill();
                    } else {
                        item.r += 2.8;
                        item.alpha -= 0.018;
                        if (item.alpha <= 0) { bursts.splice(b, 1); continue; }
                        ctx.beginPath();
                        ctx.arc(item.x, item.y, item.r, 0, Math.PI * 2);
                        ctx.strokeStyle = item.color + item.alpha + ')';
                        ctx.lineWidth = 1.2;
                        ctx.stroke();
                    }
                }

                requestAnimationFrame(animate);
            }

            resize();
            createParticles();
            animate();
            window.addEventListener('resize', () => { resize(); createParticles(); });
        })();

        // Command Palette Keyboard Shortcut (Ctrl+K / Cmd+K)
        (() => {
            const modalEl = document.getElementById('commandPaletteModal');
            if (!modalEl || typeof bootstrap === 'undefined') return;
            const modal = new bootstrap.Modal(modalEl);

            modalEl.addEventListener('shown.bs.modal', () => {
                document.getElementById('cmd-search-input')?.focus();
            });

            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    modal.toggle();
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
