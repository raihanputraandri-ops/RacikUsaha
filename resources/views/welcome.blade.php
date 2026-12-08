<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>RacikUsaha — Dari Resep Menjadi Peluang Usaha</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <style>
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            :root {
                --bg: #060812;
                --accent-orange: #ff7a3d;
                --accent-amber: #ffb347;
                --accent-green: #34d399;
                --accent-purple: #a78bfa;
                --accent-cyan: #22d3ee;
                --text: #f8fafc;
                --text-sec: rgba(241,245,249,.72);
                --glass: rgba(255,255,255,.055);
                --glass-border: rgba(255,255,255,.11);
            }

            body {
                background: var(--bg);
                color: var(--text);
                font-family: 'Inter', -apple-system, system-ui, sans-serif;
                overflow-x: hidden;
                min-height: 100vh;
            }

            body::before {
                content: '';
                position: fixed;
                inset: 0;
                background:
                    radial-gradient(ellipse 85% 65% at 15% 0%, rgba(167,139,250,.15), transparent 60%),
                    radial-gradient(ellipse 75% 55% at 88% 12%, rgba(255,122,61,.12), transparent 58%),
                    radial-gradient(ellipse 70% 60% at 50% 100%, rgba(52,211,153,.10), transparent 60%);
                pointer-events: none;
            }

            .tech-grid-overlay {
                position: fixed;
                inset: 0;
                pointer-events: none;
                background-image:
                    linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
                background-size: 48px 48px;
                mask-image: radial-gradient(ellipse 85% 75% at 50% 35%, #000 35%, transparent 100%);
                -webkit-mask-image: radial-gradient(ellipse 85% 75% at 50% 35%, #000 35%, transparent 100%);
            }

            a { text-decoration: none; color: inherit; }

            .welcome-wrapper {
                position: relative;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 5rem 1.5rem 3.5rem;
            }

            .orb {
                position: fixed;
                border-radius: 50%;
                filter: blur(95px);
                pointer-events: none;
                mix-blend-mode: screen;
                animation: orb-float 22s ease-in-out infinite alternate;
            }

            .orb-1 { width: 420px; height: 420px; top: -120px; left: -100px; background: rgba(167,139,250,.28); }
            .orb-2 { width: 380px; height: 380px; bottom: -100px; right: -80px; background: rgba(255,122,61,.24); animation-delay: -8s; animation-direction: reverse; }
            .orb-3 { width: 280px; height: 280px; top: 40%; left: 50%; background: rgba(52,211,153,.16); animation-delay: -4s; }

            @keyframes orb-float {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(28px, -22px) scale(1.14); }
            }

            .welcome-nav {
                position: absolute;
                top: 0; left: 0; right: 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 1.5rem clamp(1.5rem, 5vw, 4rem);
                z-index: 10;
            }

            .welcome-brand {
                display: flex;
                align-items: center;
                gap: .55rem;
                font-weight: 800;
                font-size: 1.2rem;
                color: #fff;
            }

            .welcome-brand-icon {
                width: 36px; height: 36px;
                display: grid;
                place-items: center;
                border-radius: 10px;
                background: linear-gradient(135deg, var(--accent-orange), #ff4e26);
                color: #fff;
                font-size: .95rem;
                box-shadow: 0 4px 20px rgba(255,122,61,.35);
            }

            .welcome-links { display: flex; gap: .5rem; }

            .welcome-link {
                padding: .55rem 1.2rem;
                border-radius: 10px;
                font-weight: 600;
                font-size: .9rem;
                color: rgba(255,255,255,.78);
                transition: all .2s;
            }

            .welcome-link:hover { color: #fff; background: rgba(255,255,255,.08); }

            .welcome-link-primary {
                background: linear-gradient(135deg, var(--accent-orange), #ff4e26);
                color: #fff;
                box-shadow: 0 4px 20px rgba(255,122,61,.3);
            }

            .welcome-link-primary:hover {
                color: #fff;
                transform: translateY(-2px);
                box-shadow: 0 8px 30px rgba(255,122,61,.45);
            }

            .welcome-hero {
                position: relative;
                z-index: 5;
                text-align: center;
                max-width: 820px;
                animation: hero-enter .8s cubic-bezier(.2,.8,.2,1) both;
            }

            @keyframes hero-enter {
                from { opacity: 0; transform: translateY(28px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .welcome-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 18px;
                border-radius: 999px;
                background: rgba(255,122,61,.12);
                border: 1px solid rgba(255,122,61,.26);
                color: #ffb38a;
                font-size: .75rem;
                font-weight: 700;
                letter-spacing: .15em;
                text-transform: uppercase;
                margin-bottom: 1.5rem;
            }

            .welcome-title {
                font-family: 'Playfair Display', serif;
                font-size: clamp(3rem, 7vw, 5.4rem);
                font-weight: 800;
                line-height: 1.03;
                letter-spacing: -.04em;
                margin-bottom: 1.5rem;
            }

            .welcome-title-gradient {
                color: #ff9a52;
                filter: drop-shadow(0 0 24px rgba(255,122,61,.42));
            }

            .welcome-desc {
                font-size: 1.15rem;
                line-height: 1.7;
                color: var(--text-sec);
                max-width: 580px;
                margin: 0 auto 2.5rem;
            }

            .welcome-cta {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 16px 32px;
                border-radius: 16px;
                background: linear-gradient(135deg, var(--accent-orange), #ff4e26);
                color: #fff;
                font-weight: 700;
                font-size: 1.05rem;
                box-shadow: 0 12px 40px rgba(255,122,61,.38);
                transition: all .25s;
            }

            .welcome-cta:hover {
                color: #fff;
                transform: translateY(-3px);
                box-shadow: 0 16px 50px rgba(255,122,61,.5);
            }

            .welcome-cta i { transition: transform .2s; }
            .welcome-cta:hover i { transform: translateX(4px); }

            .welcome-features {
                position: relative;
                z-index: 5;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 1.25rem;
                max-width: 840px;
                width: 100%;
                margin-top: 3.5rem;
                animation: hero-enter .8s cubic-bezier(.2,.8,.2,1) .2s both;
            }

            .welcome-feature {
                padding: 24px;
                border-radius: 20px;
                background: var(--glass);
                border: 1px solid var(--glass-border);
                backdrop-filter: blur(18px);
                transition: all .3s;
            }

            .welcome-feature:hover {
                transform: translateY(-5px);
                border-color: rgba(255,122,61,.3);
                box-shadow: 0 18px 44px rgba(0,0,0,.4);
            }

            .feature-icon {
                width: 48px; height: 48px;
                display: grid;
                place-items: center;
                border-radius: 14px;
                font-size: 1.3rem;
                margin-bottom: 14px;
            }

            .feature-icon-1 { background: rgba(255,122,61,.14); color: var(--accent-orange); }
            .feature-icon-2 { background: rgba(52,211,153,.14); color: var(--accent-green); }
            .feature-icon-3 { background: rgba(167,139,250,.14); color: var(--accent-purple); }

            .welcome-feature h3 {
                font-family: 'Inter', sans-serif;
                font-weight: 700;
                font-size: 1rem;
                margin-bottom: 6px;
            }

            .welcome-feature p {
                font-size: .88rem;
                color: var(--text-sec);
                line-height: 1.55;
                margin: 0;
            }

            #welcome-particles {
                position: fixed;
                inset: 0;
                width: 100%; height: 100%;
                pointer-events: none;
                z-index: 1;
            }

            .welcome-footer {
                position: absolute;
                bottom: 1rem;
                left: 0; right: 0;
                text-align: center;
                z-index: 5;
                font-size: .82rem;
                color: rgba(255,255,255,.36);
            }

            ::selection { background: var(--accent-orange); color: #fff; }
        </style>
    </head>
    <body>
        <div class="tech-grid-overlay" aria-hidden="true"></div>
        <canvas id="welcome-particles" aria-hidden="true"></canvas>

        <div class="welcome-wrapper">
            <div class="orb orb-1" aria-hidden="true"></div>
            <div class="orb orb-2" aria-hidden="true"></div>
            <div class="orb orb-3" aria-hidden="true"></div>

            @if (Route::has('login'))
                <nav class="welcome-nav">
                    <a class="welcome-brand" href="/">
                        <span class="welcome-brand-icon"><i class="bi bi-stars"></i></span>
                        RACIKUSAHA
                    </a>
                    <div class="welcome-links">
                        @auth
                            <a href="{{ url('/resep') }}" class="welcome-link welcome-link-primary">
                                Jelajahi Resep
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="welcome-link">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="welcome-link welcome-link-primary">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </div>
                </nav>
            @endif

            <div class="welcome-hero">
                <div class="welcome-eyebrow">
                    <i class="bi bi-stars"></i>
                    Platform resep & peluang usaha
                </div>

                <h1 class="welcome-title">
                    Dari resep,<br>
                    <span class="welcome-title-gradient">menjadi peluang.</span>
                </h1>

                <p class="welcome-desc">
                    Temukan inspirasi resep rumahan, hitung modal per porsi, dan kembangkan usaha kulinermu bersama RacikUsaha.
                </p>

                <a href="{{ url('/resep') }}" class="welcome-cta">
                    Jelajahi Resep
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="welcome-features">
                <div class="welcome-feature">
                    <div class="feature-icon feature-icon-1"><i class="bi bi-journal-richtext"></i></div>
                    <h3>Resep Teruji</h3>
                    <p>Koleksi resep rumahan dari UMKM kuliner terpercaya, siap untuk dijual kembali.</p>
                </div>
                <div class="welcome-feature">
                    <div class="feature-icon feature-icon-2"><i class="bi bi-calculator"></i></div>
                    <h3>Hitung Modal</h3>
                    <p>Estimasi biaya bahan baku per porsi & simulasi margin profit secara real-time.</p>
                </div>
                <div class="welcome-feature">
                    <div class="feature-icon feature-icon-3"><i class="bi bi-rocket-takeoff"></i></div>
                    <h3>Mulai Usaha</h3>
                    <p>Dari ide resep menjadi peluang usaha kuliner yang nyata dan terukur.</p>
                </div>
            </div>

            <p class="welcome-footer">
                © {{ date('Y') }} RacikUsaha ✦
            </p>
        </div>

        <script>
            (() => {
                const c = document.getElementById('welcome-particles');
                if (!c || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                const ctx = c.getContext('2d');
                let particles = [];
                const mouse = { x: null, y: null, active: false };
                const colors = ['rgba(255,122,61,', 'rgba(52,211,153,', 'rgba(167,139,250,', 'rgba(34,211,238,'];

                addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; mouse.active = true; }, { passive: true });
                addEventListener('mouseleave', () => { mouse.active = false; });

                function resize() { c.width = innerWidth; c.height = innerHeight; }

                function init() {
                    particles = [];
                    for (let i = 0; i < Math.min(64, Math.max(24, innerWidth / 25)); i++) {
                        particles.push({
                            x: Math.random() * c.width, y: Math.random() * c.height,
                            s: Math.random() * 2.2 + .7, sx: (Math.random() - .5) * .3, sy: (Math.random() - .5) * .3,
                            color: colors[Math.floor(Math.random() * 4)],
                            o: Math.random() * .45 + .15, p: Math.random() * Math.PI * 2,
                        });
                    }
                }

                function draw() {
                    ctx.clearRect(0, 0, c.width, c.height);
                    particles.forEach((p, i) => {
                        p.x += p.sx; p.y += p.sy; p.p += .012;
                        if (mouse.active && mouse.x !== null) {
                            const dx = mouse.x - p.x, dy = mouse.y - p.y, d = Math.hypot(dx, dy);
                            if (d < 160 && d > 1) {
                                p.x += (dx / d) * .22; p.y += (dy / d) * .22;
                                ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(mouse.x, mouse.y);
                                ctx.strokeStyle = `rgba(255,122,61,${.16 * (1 - d / 160)})`; ctx.stroke();
                            }
                        }
                        if (p.x < 0) p.x = c.width; if (p.x > c.width) p.x = 0;
                        if (p.y < 0) p.y = c.height; if (p.y > c.height) p.y = 0;
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, p.s, 0, Math.PI * 2);
                        ctx.fillStyle = p.color + Math.max(.06, p.o + Math.sin(p.p) * .15) + ')';
                        ctx.fill();
                        for (let j = i + 1; j < particles.length; j++) {
                            const q = particles[j], d = Math.hypot(p.x - q.x, p.y - q.y);
                            if (d < 110) {
                                ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y);
                                ctx.strokeStyle = `rgba(255,255,255,${.04 * (1 - d / 110)})`;
                                ctx.stroke();
                            }
                        }
                    });
                    requestAnimationFrame(draw);
                }

                resize(); init(); draw();
                addEventListener('resize', () => { resize(); init(); });
            })();
        </script>
    </body>
</html>
