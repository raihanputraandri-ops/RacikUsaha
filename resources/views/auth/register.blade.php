@extends('layouts.app')

@section('title', 'Buat Akun — RACIKUSAHA')

@push('styles')
    <style>
        .register-shell {
            min-height: 620px;
            border-radius: var(--radius-xl);
            overflow: hidden;
            border: 1px solid var(--glass-border);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22);
        }

        .register-intro {
            min-height: 620px;
            padding: clamp(34px, 5vw, 64px);
            color: #fff;
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: #163f36;
        }

        .register-intro h1 {
            max-width: 560px;
            margin-top: 22px;
            font-size: clamp(2.6rem, 5vw, 4.4rem);
            line-height: 1.05;
        }

        .register-intro h1 span {
            color: var(--accent-orange);
            filter: drop-shadow(0 0 20px var(--accent-orange-glow));
        }

        .register-intro p {
            max-width: 520px;
            color: var(--text-secondary);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .register-points {
            margin-top: 38px;
            padding: 0;
            list-style: none;
        }

        .register-points li {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px;
            color: rgba(255, 255, 255, .82);
        }

        .register-points i {
            color: #34d399;
            font-size: 1.15rem;
        }

        .register-form {
            padding: clamp(30px, 5vw, 60px);
            background: #1e2030;
        }

        .register-form .form-control {
            border-color: var(--glass-border);
            border-radius: 12px;
            min-height: 49px;
            background: #252738;
            color: var(--text-primary);
        }

        .register-form .form-control:focus {
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 .2rem var(--accent-orange-glow);
            background: #252738;
            color: var(--text-primary);
        }

        .strength-bar {
            height: 5px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            overflow: hidden;
            margin-top: 8px;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.25s ease, background 0.25s ease;
        }

        @media (max-width: 767px) {

            .register-shell,
            .register-intro {
                min-height: auto;
                border-radius: var(--radius-lg);
            }

            .register-intro {
                padding: 34px 26px;
            }

            .register-intro h1 {
                font-size: 2.8rem;
            }

            .register-points {
                margin-top: 24px;
            }

            .register-form {
                padding: 30px 24px 34px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="register-shell row g-0 fade-up">
        <section class="register-intro col-lg-6 d-flex flex-column justify-content-center">
            <div class="eyebrow">Inspirasi kuliner untuk dijual lagi</div>
            <h1>Racik resep,<br><span>bangun peluang.</span></h1>
            <p>Gabung bersama komunitas RacikUsaha untuk menemukan resep rumahan, menghitung modal, dan mengembangkan ide
                jualanmu.</p>
            <ul class="register-points">
                <li><i class="bi bi-check-circle-fill"></i><span>Simpan dan jelajahi resep pilihan</span></li>
                <li><i class="bi bi-check-circle-fill"></i><span>Lihat estimasi biaya & simulasi profit per porsi</span></li>
                <li><i class="bi bi-check-circle-fill"></i><span>Dapatkan inspirasi untuk usaha kuliner</span></li>
            </ul>
        </section>

        <section class="register-form col-lg-6 d-flex flex-column justify-content-center">
            <div class="mb-4">
                <div class="eyebrow mb-2">Mulai perjalananmu</div>
                <h2 class="h1 mb-2" style="color: var(--text-primary)">Buat akun baru</h2>
                <p class="mb-0" style="color: var(--text-secondary)">Daftar gratis dan mulai temukan resep favoritmu.</p>
            </div>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="name">Nama lengkap</label>
                    <input class="form-control" id="name" name="name" type="text" value="{{ old('name') }}"
                        required autofocus placeholder="Contoh: Budi Santoso">
                    @error('name')
                        <div class="small mt-1" style="color: #ff8585">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="email">Email</label>
                    <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}"
                        required placeholder="nama@email.com">
                    @error('email')
                        <div class="small mt-1" style="color: #ff8585">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="reg-password">Kata sandi</label>
                        <input class="form-control" id="reg-password" name="password" type="password" required
                            placeholder="Min. 8 karakter">
                        <div class="strength-bar">
                            <div class="strength-fill" id="reg-strength-fill"></div>
                        </div>
                        <div class="small mt-1" id="reg-strength-text" style="font-size:.75rem;color:var(--text-muted)">Min.
                            8 karakter</div>
                        @error('password')
                            <div class="small mt-1" style="color: #ff8585">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="password_confirmation">Ulangi kata sandi</label>
                        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password"
                            required placeholder="Ulangi kata sandi">
                    </div>
                </div>
                <button class="btn btn-brand w-100 mt-4 py-2" type="submit">Buat akun <i
                        class="bi bi-arrow-right ms-1"></i></button>
            </form>

            <p class="text-center small mt-4 mb-0" style="color: var(--text-secondary)">Sudah punya akun? <a
                    style="color: #ff9a68; font-weight: 600" href="{{ route('login') }}">Masuk di sini</a></p>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const pass = document.getElementById('reg-password');
            const fill = document.getElementById('reg-strength-fill');
            const text = document.getElementById('reg-strength-text');
            if (!pass || !fill || !text) return;

            pass.addEventListener('input', () => {
                const val = pass.value;
                let score = 0;
                if (val.length >= 8) score++;
                if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
                if (/[0-9]/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;

                const levels = [{
                        w: '0%',
                        color: 'transparent',
                        label: 'Min. 8 karakter'
                    },
                    {
                        w: '25%',
                        color: '#ff6b6b',
                        label: 'Lemah'
                    },
                    {
                        w: '50%',
                        color: '#ffb347',
                        label: 'Cukup'
                    },
                    {
                        w: '75%',
                        color: '#22d3ee',
                        label: 'Kuat'
                    },
                    {
                        w: '100%',
                        color: '#34d399',
                        label: 'Sangat kuat'
                    },
                ];
                const lvl = val.length === 0 ? levels[0] : levels[Math.max(1, score)];
                fill.style.width = lvl.w;
                fill.style.background = lvl.color;
                text.textContent = lvl.label;
                text.style.color = val.length === 0 ? 'var(--text-muted)' : lvl.color;
            });
        })();
    </script>
@endpush
