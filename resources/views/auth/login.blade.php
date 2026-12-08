@extends('layouts.app')

@section('title', 'Masuk — RACIKUSAHA')

@push('styles')
<style>
    body.auth-page {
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
        overflow-x: hidden;
        background: #171827;
        color: #f7f7fb;
    }

    body.auth-page .cosmic-backdrop,
    body.auth-page .tech-grid-overlay,
    body.auth-page .perspective-floor,
    body.auth-page .cursor-spotlight,
    body.auth-page #particles-bg,
    body.auth-page .vibe-switcher {
        display: none !important;
    }

    .auth-page {
        overflow-x: hidden;
    }

    .auth-main {
        width: 100%;
        min-height: 100vh;
        padding: 0 !important;
    }

    .login-screen {
        position: relative;
        isolation: isolate;
        display: grid;
        min-height: 100vh;
        place-items: center;
        overflow: hidden;
        padding: 4.5rem 1.25rem 2.5rem;
        background: #171827;
    }

    .login-brand {
        position: absolute;
        z-index: 2;
        top: 1.75rem;
        left: clamp(24px, 6vw, 88px);
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: .04em;
    }

    .login-brand:hover { color: #fff; }

    .login-brand .brand-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: transparent;
        color: #ff9a68;
        font-size: 1rem;
        box-shadow: none;
    }

    .login-vibe-wrap {
        position: absolute;
        z-index: 2;
        top: 1.75rem;
        right: clamp(24px, 6vw, 88px);
    }

    .login-panel {
        position: relative;
        z-index: 1;
        width: min(100%, 450px);
        padding: clamp(28px, 3.2vw, 38px);
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 28px;
        background: #1e2030;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .28);
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
        animation: login-panel-enter .65s cubic-bezier(.2, .8, .2, 1) both;
    }

    .login-kicker {
        margin-bottom: .5rem;
        color: var(--accent-orange);
        font-family: 'Inter', sans-serif;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .login-title {
        margin-bottom: .7rem;
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: clamp(2rem, 4vw, 2.7rem);
        font-weight: 700;
        letter-spacing: -.03em;
        line-height: 1.08;
    }

    .login-title span {
        color: var(--accent-orange);
        filter: drop-shadow(0 0 18px var(--accent-orange-glow));
    }

    .login-description { margin-bottom: 20px; color: var(--text-secondary); line-height: 1.55; }
    .login-field { margin-bottom: 14px; }

    .login-label {
        display: block;
        margin-bottom: 6px;
        color: rgba(255, 255, 255, .82);
        font-size: .88rem;
        font-weight: 600;
    }

    .login-input-wrap {
        display: flex;
        min-height: 50px;
        align-items: center;
        gap: 12px;
        padding: 0 16px;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 14px;
        background: rgba(255, 255, 255, .05);
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
    }

    .login-input-wrap:focus-within {
        border-color: var(--accent-orange);
        background: rgba(255, 255, 255, .09);
        box-shadow: 0 0 0 4px var(--accent-orange-glow);
    }

    .login-input-icon { flex: 0 0 auto; color: rgba(255, 255, 255, .55); font-size: 1.05rem; }

    .login-input {
        width: 100%;
        min-width: 0;
        min-height: 48px;
        padding: 0;
        border: 0;
        outline: 0;
        background: transparent;
        color: #fff;
    }

    .login-input::placeholder { color: rgba(255, 255, 255, .38); }

    .login-input:-webkit-autofill,
    .login-input:-webkit-autofill:hover,
    .login-input:-webkit-autofill:focus {
        -webkit-text-fill-color: #fff;
        -webkit-box-shadow: 0 0 0 1000px #14192b inset;
    }

    .login-password-toggle {
        display: grid;
        flex: 0 0 auto;
        width: 36px;
        height: 36px;
        place-items: center;
        padding: 0;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: rgba(255, 255, 255, .58);
        transition: color .2s;
    }

    .login-password-toggle:hover { color: var(--accent-orange); }
    .login-error { margin: -4px 0 16px; color: #ff8585; font-size: .88rem; }

    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 4px 0 18px;
        color: var(--text-secondary);
        font-size: .9rem;
    }

    .login-remember { display: inline-flex; align-items: center; gap: 9px; cursor: pointer; }
    .login-remember input { width: 16px; height: 16px; accent-color: var(--accent-orange); }

    .login-submit {
        display: flex;
        width: 100%;
        min-height: 50px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 0;
        border-radius: 14px;
        background: #ff6a2a;
        box-shadow: 0 10px 30px var(--accent-orange-glow), inset 0 1px rgba(255, 255, 255, .2);
        color: #fff;
        font-size: 1rem;
        font-weight: 700;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .login-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 36px rgba(255, 106, 42, .28);
        color: #fff;
    }

    .login-submit i { transition: transform .2s ease; }
    .login-submit:hover i { transform: translateX(4px); }

    .login-footer {
        margin: 18px 0 0;
        color: var(--text-secondary);
        font-size: .9rem;
        text-align: center;
    }

    .login-footer a {
        color: #ff6a2a;
        font-weight: 700;
    }
    .login-footer a:hover { color: var(--accent-amber); }

    .login-bottom-note {
        position: absolute;
        z-index: 1;
        right: 1rem;
        bottom: 1.2rem;
        left: 1rem;
        margin: 0;
        color: rgba(255, 255, 255, .36);
        font-size: .78rem;
        letter-spacing: .04em;
        text-align: center;
    }

    @keyframes login-panel-enter {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @media (max-width: 575px) {
        .login-screen { padding: 4.5rem 1rem 1rem; }
        .login-brand { top: 1rem; left: 1.25rem; }
        .login-vibe-wrap { top: 1rem; right: 1.25rem; }
        .login-panel { border-radius: 23px; }
        .login-bottom-note { display: none; }
    }
</style>
@endpush

@section('content')
<section class="login-screen" id="login-screen">
    <a class="login-brand" href="{{ route('recipes.index') }}">
        <span class="brand-mark"><i class="bi bi-stars"></i></span>
        <span>RACIKUSAHA</span>
    </a>

    <div class="login-vibe-wrap">
        <div class="vibe-switcher" title="Ganti Atmosfer Tema">
            <button type="button" class="vibe-dot" data-set-vibe="sunset" aria-label="Tema Cosmic Ember"></button>
            <button type="button" class="vibe-dot" data-set-vibe="cyber" aria-label="Tema Neon Cyber"></button>
            <button type="button" class="vibe-dot" data-set-vibe="emerald" aria-label="Tema Bio Emerald"></button>
            <button type="button" class="vibe-dot" data-set-vibe="royal" aria-label="Tema Royal Gold"></button>
        </div>
    </div>

    <div class="login-panel">
        <p class="login-kicker">Selamat datang kembali</p>
        <h1 class="login-title">Masuk ke<br><span>RacikUsaha.</span></h1>
        <p class="login-description">Lanjutkan mencari inspirasi resep dan peluang usaha kulinermu.</p>

        @if ($errors->any())
            <div class="login-error" role="alert">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="login-field">
                <label class="login-label" for="email">Email</label>
                <div class="login-input-wrap">
                    <i class="bi bi-envelope login-input-icon" aria-hidden="true"></i>
                    <input
                        class="login-input"
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="login-field">
                <label class="login-label" for="password">Kata sandi</label>
                <div class="login-input-wrap">
                    <i class="bi bi-lock login-input-icon" aria-hidden="true"></i>
                    <input
                        class="login-input"
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        class="login-password-toggle"
                        id="toggle-login-password"
                        type="button"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                    >
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="login-options">
                <label class="login-remember" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button class="login-submit" type="submit">
                <span>Masuk</span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>
        </form>

        <p class="login-footer">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>
    </div>

    <p class="login-bottom-note">Dari resep menjadi peluang usaha ✦</p>
</section>
@endsection

@push('scripts')
<script>
    (() => {
        const password = document.getElementById('password');
        const toggle = document.getElementById('toggle-login-password');
        if (!password || !toggle) return;

        toggle.addEventListener('click', () => {
            const showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(showPassword));
            toggle.setAttribute('aria-label', showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            toggle.querySelector('i').className = showPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    })();
</script>
@endpush
