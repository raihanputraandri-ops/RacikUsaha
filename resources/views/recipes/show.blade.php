@extends('layouts.app')
@section('title',$recipe->title.' — RacikUsaha')

@push('styles')
<style>
    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--accent-orange);
        font-weight: 600;
        transition: all .2s;
    }
    .detail-back:hover {
        color: var(--accent-green);
        transform: translateX(-3px);
    }

    .detail-image {
        border: 1px solid var(--glass-border);
        box-shadow: 0 24px 70px rgba(0,0,0,.5);
    }

    .detail-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 999px;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        font-size: .85rem;
        color: var(--text-secondary);
        backdrop-filter: blur(10px);
    }
    .detail-meta-chip i { color: var(--accent-orange); }

    /* Interactive Step Checklist */
    .step-card {
        display: flex;
        gap: 16px;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
        transition: all .25s ease;
        backdrop-filter: blur(10px);
        cursor: pointer;
        user-select: none;
    }
    .step-card:hover {
        border-color: var(--accent-orange);
        background: var(--bg-card-hover);
        transform: translateX(4px);
    }
    .step-card.is-done {
        border-color: rgba(255,106,42,.35);
        background: rgba(255,106,42,.08);
    }
    .step-card.is-done .step-number {
        background: var(--accent-orange);
        box-shadow: 0 4px 16px var(--accent-green-glow);
    }
    .step-card.is-done p {
        text-decoration: line-through;
        opacity: 0.65;
    }

    .steps-progress-track {
        height: 6px;
        border-radius: 999px;
        background: rgba(255,255,255,.08);
        overflow: hidden;
    }
    .steps-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: var(--accent-orange);
        transition: width .35s ease;
    }

    /* Smart Cooking Timer */
    .timer-widget {
        padding: 16px 20px;
        border-radius: var(--radius-md);
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(14px);
    }
    .timer-display {
        font-variant-numeric: tabular-nums;
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--accent-amber);
        letter-spacing: .04em;
    }

    /* Ingredients & Portion Scaler */
    .ingredient-row-detail {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid var(--line);
        transition: background .2s;
    }
    .ingredient-row-detail:hover {
        background: rgba(255,255,255,.03);
        padding-left: 8px;
        padding-right: 8px;
        margin: 0 -8px;
        border-radius: 8px;
    }

    .cost-highlight {
        border-radius: var(--radius-md);
        padding: 18px 20px;
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
    }
    .cost-highlight small {
        color: var(--accent-orange);
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        font-size: .72rem;
    }
    .cost-highlight h2 {
        color: var(--accent-amber);
        font-family: 'Inter', sans-serif;
    }

    .profit-box {
        border-radius: var(--radius-md);
        padding: 16px 18px;
        background: rgba(255,106,42,.08);
        border: 1px solid rgba(255,106,42,.24);
    }

    .sidebar-card {
        position: sticky;
        top: 84px;
    }

    @media print {
        nav, footer, .cosmic-backdrop, .tech-grid-overlay, .perspective-floor, #particles-bg, .timer-widget, .no-print { display: none !important; }
        body { background: #fff !important; color: #000 !important; }
        .food-card { border: 1px solid #ccc !important; background: #fff !important; color: #000 !important; }
    }
</style>
@endpush

@php
    $image = $recipe->images->first()?->image_path;
    $imageUrl = $image && filter_var($image, FILTER_VALIDATE_URL) ? $image : ($image ? asset('storage/' . $image) : null);
    $stepsJson = $recipe->steps->map(fn($s) => ['num' => $s->step_number, 'text' => $s->instruction])->values();
    $chartPalette = ['#ff6a2a'];
    $totalCostSafe = max(1, (float) $recipe->estimated_total_cost);
    $topIngredients = $recipe->ingredients->sortByDesc(fn($i) => (float) $i->pivot->subtotal_cost)->values();
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <a href="{{ route('recipes.index') }}" class="detail-back">
        <i class="bi bi-arrow-left"></i> Kembali ke resep
    </a>
    <div class="d-flex flex-wrap gap-2">
        @if ($recipe->steps->count() > 0)
            <button type="button" class="btn btn-sm btn-brand rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#kitchenFocusModal">
                <i class="bi bi-display me-1"></i> Mode Masak Fokus
            </button>
        @endif
        <button type="button" class="btn btn-sm btn-soft rounded-pill px-3" id="copy-shopping-list">
            <i class="bi bi-cart-check me-1"></i> Salin Daftar Belanja
        </button>
        <button type="button" class="btn btn-sm btn-soft rounded-pill px-3" id="copy-recipe-link">
            <i class="bi bi-share me-1"></i> Salin Link
        </button>
        <button type="button" class="btn btn-sm btn-soft rounded-pill px-3" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>
</div>

<div class="row g-4 g-lg-5 mt-1">
    <div class="col-lg-7 fade-up">
        @if($imageUrl)
            <img class="detail-image shadow-sm" src="{{ $imageUrl }}" alt="Foto {{ $recipe->title }}">
        @else
            <div class="food-placeholder rounded-4" style="height: 320px; border: 1px solid var(--glass-border);">🍲</div>
        @endif

        <div class="mt-4">
            <span class="category">{{ $recipe->category->name }}</span>
            <h1 class="display-5 fw-bold mt-2" style="letter-spacing: -.03em">{{ $recipe->title }}</h1>
            <p class="lead" style="color: var(--text-secondary)">{{ $recipe->description }}</p>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <span class="detail-meta-chip"><i class="bi bi-shop"></i>{{ $recipe->umkmProfile->business_name }}</span>
                <span class="detail-meta-chip"><i class="bi bi-clock"></i>{{ $recipe->preparation_time }} menit</span>
                <span class="detail-meta-chip"><i class="bi bi-people"></i>Standar {{ $recipe->portion }} porsi</span>
            </div>

            <!-- Interactive Cooking Timer -->
            <div class="timer-widget mb-4 no-print">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="eyebrow" style="font-size:.68rem"><i class="bi bi-stopwatch me-1"></i>Smart Timer Memasak</div>
                        <div class="timer-display" id="timer-display">{{ sprintf('%02d:00', max(1, (int) $recipe->preparation_time)) }}</div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-soft px-2" data-timer-set="3">3m</button>
                        <button type="button" class="btn btn-sm btn-soft px-2" data-timer-set="5">5m</button>
                        <button type="button" class="btn btn-sm btn-soft px-2" data-timer-set="10">10m</button>
                        <button type="button" class="btn btn-sm btn-soft px-2" data-timer-set="{{ max(1, (int) $recipe->preparation_time) }}">Resep ({{ max(1, (int) $recipe->preparation_time) }}m)</button>
                        <button type="button" class="btn btn-sm btn-brand px-3" id="timer-toggle"><i class="bi bi-play-fill"></i> Mulai</button>
                        <button type="button" class="btn btn-sm btn-soft px-2" id="timer-reset" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></button>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h3 mb-0" style="font-family: 'Inter', sans-serif; font-weight: 700">Cara membuat</h2>
                <span class="small no-print" id="steps-progress-label" style="color: var(--accent-green)">0 / {{ $recipe->steps->count() }} selesai</span>
            </div>
            <div class="steps-progress-track mb-3 no-print">
                <div class="steps-progress-fill" id="steps-progress-fill"></div>
            </div>
            <p class="small mb-3 no-print" style="color: var(--text-muted)">
                <i class="bi bi-check2-square me-1"></i> Klik langkah untuk menandai progres atau gunakan <strong>Mode Masak Fokus</strong> di atas.
            </p>

            <div class="d-flex flex-column gap-3" id="cooking-steps-list">
                @foreach($recipe->steps as $s)
                    <div class="step-card" role="button" tabindex="0">
                        <span class="step-number">{{ $s->step_number }}</span>
                        <p class="mb-0 pt-1">{{ $s->instruction }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-5 fade-up">
        <div class="food-card p-4 p-lg-4 sidebar-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 mb-0" style="font-family:'Inter',sans-serif;font-weight:700;letter-spacing:normal;color:var(--text-primary)">Bahan & Skala Porsi</h2>
                <span class="icon-bubble"><i class="bi bi-receipt"></i></span>
            </div>

            <!-- Interactive Portion Scaler -->
            <div class="p-3 rounded-4 mb-3 no-print" style="background: rgba(255,255,255,.04); border: 1px solid var(--glass-border)">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold" style="color: var(--text-secondary)">Target Produksi:</span>
                    <span class="badge rounded-pill" style="background: rgba(255,255,255,.1); color: var(--accent-amber)" id="portion-badge">{{ $recipe->portion }} porsi (1x)</span>
                </div>
                <div class="d-flex flex-wrap gap-1 align-items-center">
                    <button type="button" class="btn btn-sm btn-soft is-active" data-scale="1">1x</button>
                    <button type="button" class="btn btn-sm btn-soft" data-scale="2">2x</button>
                    <button type="button" class="btn btn-sm btn-soft" data-scale="5">5x</button>
                    <button type="button" class="btn btn-sm btn-soft" data-scale="10">10x</button>
                    <div class="input-group input-group-sm ms-auto" style="width: 110px;">
                        <input type="number" min="1" max="5000" id="custom-portion-input" class="form-control text-center" value="{{ $recipe->portion }}" aria-label="Custom porsi">
                        <span class="input-group-text bg-transparent border-secondary text-secondary" style="font-size:.72rem">porsi</span>
                    </div>
                </div>
            </div>

            <!-- SVG Cost Breakdown Donut -->
            @if ($topIngredients->count() > 0 && $recipe->estimated_total_cost > 0)
                <div class="d-flex align-items-center gap-3 p-3 rounded-4 mb-3 no-print" style="background: rgba(255,255,255,.03); border: 1px solid var(--line)">
                    <svg width="78" height="78" viewBox="0 0 100 100" style="flex-shrink:0;transform:rotate(-90deg)">
                        @php($offset = 0)
                        @php($circumference = 251.33)
                        @foreach ($topIngredients->take(5) as $idx => $ing)
                            @php($pct = ((float) $ing->pivot->subtotal_cost / $totalCostSafe))
                            @php($dash = $pct * $circumference)
                            <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $chartPalette[$idx % count($chartPalette)] }}" stroke-width="14" stroke-dasharray="{{ $dash }} {{ $circumference }}" stroke-dashoffset="-{{ $offset }}"></circle>
                            @php($offset += $dash)
                        @endforeach
                    </svg>
                    <div class="small w-100">
                        <div class="fw-semibold mb-1" style="font-size:.75rem;color:var(--text-secondary)">Komposisi Biaya Bahan</div>
                        @foreach ($topIngredients->take(3) as $idx => $ing)
                            @php($share = round(((float) $ing->pivot->subtotal_cost / $totalCostSafe) * 100))
                            <div class="d-flex justify-content-between align-items-center" style="font-size:.74rem">
                                <span class="text-truncate me-2" style="max-width:140px;color:var(--text-muted)">
                                    <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:{{ $chartPalette[$idx % count($chartPalette)] }};margin-right:4px"></span>{{ $ing->name }}
                                </span>
                                <strong>{{ $share }}%</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div id="scaled-ingredients-list">
                @foreach($recipe->ingredients as $i)
                    <div class="ingredient-row-detail" data-ing-name="{{ $i->name }}" data-ing-unit="{{ $i->pivot->unit }}">
                        <span>
                            {{ $i->name }}
                            <small class="d-block" style="color: var(--text-muted)">
                                <span class="ing-qty" data-base-qty="{{ (float) $i->pivot->quantity }}">{{ rtrim(rtrim(number_format((float) $i->pivot->quantity, 3, '.', ''), '0'), '.') }}</span>
                                {{ $i->pivot->unit }}
                            </small>
                        </span>
                        <b class="ing-cost" data-base-cost="{{ (float) $i->pivot->subtotal_cost }}" style="color: var(--accent-green)">Rp{{ number_format($i->pivot->subtotal_cost,0,',','.') }}</b>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between mt-4" style="color: var(--text-secondary)">
                <span>Total biaya resep (<span id="total-portion-label">{{ $recipe->portion }}</span> porsi)</span>
                <b id="scaled-total-cost" data-base-total="{{ (float) $recipe->estimated_total_cost }}" style="color: var(--text-primary)">Rp{{ number_format($recipe->estimated_total_cost,0,',','.') }}</b>
            </div>

            <div class="cost-highlight mt-3">
                <small>ESTIMASI MODAL PER PORSI</small>
                <h2 class="mb-0 mt-1" id="base-portion-cost" data-cost="{{ (float) $recipe->estimated_cost_per_portion }}">Rp{{ number_format($recipe->estimated_cost_per_portion,0,',','.') }}</h2>
            </div>

            <!-- Inline Quick Profit Simulator -->
            <div class="profit-box mt-3 no-print">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold" style="color: var(--accent-green)"><i class="bi bi-graph-up-arrow me-1"></i>Simulasi Harga Jual</span>
                    <strong class="small" id="detail-sell-price" style="color: #fff">Rp{{ number_format(ceil(($recipe->estimated_cost_per_portion * 1.6) / 500) * 500, 0, ',', '.') }}</strong>
                </div>
                <input
                    type="range"
                    class="form-range"
                    id="detail-price-slider"
                    style="accent-color: var(--accent-green)"
                    min="{{ max(1000, (int) round($recipe->estimated_cost_per_portion)) }}"
                    max="{{ max(20000, (int) round($recipe->estimated_cost_per_portion * 4)) }}"
                    step="500"
                    value="{{ max(1000, (int) (ceil(($recipe->estimated_cost_per_portion * 1.6) / 500) * 500)) }}"
                >
                <div class="d-flex justify-content-between small mt-1">
                    <span style="color: var(--text-secondary)">Untung / porsi: <strong id="detail-profit-unit" style="color: var(--accent-green)">-</strong></span>
                    <span style="color: var(--text-secondary)">Margin: <strong id="detail-margin-pct" style="color: var(--accent-amber)">-</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kitchen Focus Mode Modal -->
@if ($recipe->steps->count() > 0)
<div class="modal fade" id="kitchenFocusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered">
        <div class="modal-content p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="eyebrow" style="font-size:.68rem">Mode Masak Fokus</div>
                    <h4 class="mb-0 fw-bold" style="font-family:'Inter',sans-serif">{{ $recipe->title }}</h4>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="steps-progress-track mb-4">
                <div class="steps-progress-fill" id="focus-progress-fill" style="width: {{ round(100 / max(1, $recipe->steps->count())) }}%"></div>
            </div>

            <div class="p-4 rounded-4 mb-4 text-center" style="background:rgba(255,255,255,.04);border:1px solid var(--glass-border);min-height:190px;display:flex;flex-direction:column;justify-content:center">
                <div class="eyebrow mb-2" id="focus-step-counter">Langkah 1 dari {{ $recipe->steps->count() }}</div>
                <p class="fs-4 mb-0 fw-medium" id="focus-step-text" style="line-height:1.55">{{ $recipe->steps->first()?->instruction }}</p>
            </div>

            <div class="d-flex justify-content-between align-items-center gap-2">
                <button type="button" class="btn btn-soft px-4" id="focus-prev"><i class="bi bi-arrow-left me-1"></i> Sebelumnya</button>
                <span class="small d-none d-md-inline" style="color:var(--text-muted)">Gunakan tombol panah ◄ ►</span>
                <button type="button" class="btn btn-brand px-4" id="focus-next">Berikutnya <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
(() => {
    const formatRp = (num) => 'Rp' + Math.round(num).toLocaleString('id-ID');
    const basePortions = Math.max(1, {{ (int) $recipe->portion }});
    const baseCostPerPortion = {{ (float) $recipe->estimated_cost_per_portion }};
    const stepsData = @json($stepsJson);

    // 1. Copy Link & Copy Scaled Shopping List
    document.getElementById('copy-recipe-link')?.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(window.location.href);
            window.racikToast?.('Link resep disalin ke clipboard!', 'bi-check2-circle', 'var(--accent-green)');
        } catch {
            window.racikToast?.('Salin link dari address bar browser.', 'bi-link-45deg', 'var(--accent-amber)');
        }
    });

    document.getElementById('copy-shopping-list')?.addEventListener('click', async () => {
        const portionText = document.getElementById('total-portion-label')?.textContent || basePortions;
        const lines = [`Daftar Belanja — {{ $recipe->title }} (${portionText} porsi):`];
        document.querySelectorAll('#scaled-ingredients-list .ingredient-row-detail').forEach((row) => {
            const name = row.dataset.ingName;
            const unit = row.dataset.ingUnit;
            const qty = row.querySelector('.ing-qty')?.textContent?.trim() || '1';
            lines.push(`- ${name}: ${qty} ${unit}`);
        });
        try {
            await navigator.clipboard.writeText(lines.join('\n'));
            window.racikToast?.(`Daftar belanja (${portionText} porsi) disalin!`, 'bi-cart-check-fill', 'var(--accent-green)');
        } catch {
            window.racikToast?.('Gagal menyalin otomatis. Cek izin clipboard browser.', 'bi-exclamation-triangle', 'var(--accent-amber)');
        }
    });

    // 2. Interactive Cooking Checklist
    const stepCards = [...document.querySelectorAll('#cooking-steps-list .step-card')];
    const progressLabel = document.getElementById('steps-progress-label');
    const progressFill = document.getElementById('steps-progress-fill');

    const refreshStepProgress = () => {
        const done = stepCards.filter((c) => c.classList.contains('is-done')).length;
        const total = stepCards.length;
        if (progressLabel) progressLabel.textContent = `${done} / ${total} selesai`;
        if (progressFill) progressFill.style.width = total > 0 ? `${(done / total) * 100}%` : '0%';
        if (total > 0 && done === total) {
            window.racikToast?.('Semua langkah selesai! Masakan siap disajikan 🎉', 'bi-trophy-fill', 'var(--accent-green)');
        }
    };

    stepCards.forEach((card) => {
        const toggle = () => { card.classList.toggle('is-done'); refreshStepProgress(); };
        card.addEventListener('click', toggle);
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
        });
    });

    // 3. Kitchen Focus Mode Navigation
    const focusModal = document.getElementById('kitchenFocusModal');
    if (focusModal && stepsData.length) {
        let focusIdx = 0;
        const counterEl = document.getElementById('focus-step-counter');
        const textEl = document.getElementById('focus-step-text');
        const fillEl = document.getElementById('focus-progress-fill');
        const prevBtn = document.getElementById('focus-prev');
        const nextBtn = document.getElementById('focus-next');

        const renderFocusStep = () => {
            const step = stepsData[focusIdx];
            counterEl.textContent = `Langkah ${focusIdx + 1} dari ${stepsData.length}`;
            textEl.textContent = step.text;
            fillEl.style.width = `${((focusIdx + 1) / stepsData.length) * 100}%`;
            prevBtn.disabled = focusIdx === 0;
            nextBtn.innerHTML = focusIdx === stepsData.length - 1
                ? 'Selesai <i class="bi bi-check-lg ms-1"></i>'
                : 'Berikutnya <i class="bi bi-arrow-right ms-1"></i>';
        };

        prevBtn?.addEventListener('click', () => { if (focusIdx > 0) { focusIdx--; renderFocusStep(); } });
        nextBtn?.addEventListener('click', () => {
            if (focusIdx < stepsData.length - 1) { focusIdx++; renderFocusStep(); }
            else { bootstrap.Modal.getInstance(focusModal)?.hide(); window.racikToast?.('Mantap! Semua langkah selesai 🎉', 'bi-trophy-fill', 'var(--accent-green)'); }
        });

        document.addEventListener('keydown', (e) => {
            if (!focusModal.classList.contains('show')) return;
            if (e.key === 'ArrowRight') nextBtn?.click();
            if (e.key === 'ArrowLeft') prevBtn?.click();
        });
        renderFocusStep();
    }

    // 4. Smart Cooking Timer
    let timerMinutes = Math.max(1, {{ (int) $recipe->preparation_time }});
    let remainingSeconds = timerMinutes * 60;
    let timerInterval = null;
    const timerDisplay = document.getElementById('timer-display');
    const timerToggle = document.getElementById('timer-toggle');

    const renderTimer = () => {
        const mins = Math.floor(remainingSeconds / 60);
        const secs = remainingSeconds % 60;
        if (timerDisplay) timerDisplay.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    };

    const stopTimer = () => {
        if (timerInterval) { clearInterval(timerInterval); timerInterval = null; }
        if (timerToggle) timerToggle.innerHTML = '<i class="bi bi-play-fill"></i> Mulai';
    };

    document.querySelectorAll('[data-timer-set]').forEach((btn) => {
        btn.addEventListener('click', () => {
            stopTimer();
            timerMinutes = parseInt(btn.dataset.timerSet, 10) || 5;
            remainingSeconds = timerMinutes * 60;
            renderTimer();
        });
    });

    document.getElementById('timer-reset')?.addEventListener('click', () => {
        stopTimer(); remainingSeconds = timerMinutes * 60; renderTimer();
    });

    timerToggle?.addEventListener('click', () => {
        if (timerInterval) { stopTimer(); return; }
        if (remainingSeconds <= 0) remainingSeconds = timerMinutes * 60;
        timerToggle.innerHTML = '<i class="bi bi-pause-fill"></i> Jeda';
        timerInterval = setInterval(() => {
            remainingSeconds--;
            renderTimer();
            if (remainingSeconds <= 0) {
                stopTimer();
                window.racikToast?.('⏰ Waktu memasak selesai! Cek masakanmu.', 'bi-alarm-fill', 'var(--accent-orange)');
            }
        }, 1000);
    });

    // 5. Interactive Portion Scaler
    const customInput = document.getElementById('custom-portion-input');
    const badge = document.getElementById('portion-badge');
    const totalPortionLabel = document.getElementById('total-portion-label');
    const totalCostEl = document.getElementById('scaled-total-cost');
    const scaleBtns = [...document.querySelectorAll('[data-scale]')];

    const applyPortionScale = (targetPortions) => {
        const safePortions = Math.max(1, targetPortions);
        const factor = safePortions / basePortions;
        if (badge) badge.textContent = `${safePortions} porsi (${Number(factor.toFixed(2))}x)`;
        if (totalPortionLabel) totalPortionLabel.textContent = safePortions;
        if (customInput && Number(customInput.value) !== safePortions) customInput.value = safePortions;

        document.querySelectorAll('.ing-qty').forEach((el) => {
            const base = parseFloat(el.dataset.baseQty || '0');
            el.textContent = Number((base * factor).toFixed(2)).toString();
        });

        document.querySelectorAll('.ing-cost').forEach((el) => {
            const base = parseFloat(el.dataset.baseCost || '0');
            el.textContent = formatRp(base * factor);
        });

        if (totalCostEl) {
            const baseTotal = parseFloat(totalCostEl.dataset.baseTotal || '0');
            totalCostEl.textContent = formatRp(baseTotal * factor);
        }
    };

    scaleBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            scaleBtns.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            applyPortionScale(Math.round(basePortions * parseFloat(btn.dataset.scale)));
        });
    });

    customInput?.addEventListener('input', () => {
        scaleBtns.forEach((b) => b.classList.remove('is-active'));
        const val = parseInt(customInput.value, 10);
        if (val >= 1) applyPortionScale(val);
    });

    // 6. Inline Profit Simulator
    const slider = document.getElementById('detail-price-slider');
    const priceLabel = document.getElementById('detail-sell-price');
    const profitUnit = document.getElementById('detail-profit-unit');
    const marginPct = document.getElementById('detail-margin-pct');

    const updateDetailSim = () => {
        if (!slider) return;
        const sell = Number(slider.value);
        const profit = sell - baseCostPerPortion;
        const margin = sell > 0 ? Math.round((profit / sell) * 100) : 0;
        if (priceLabel) priceLabel.textContent = formatRp(sell);
        if (profitUnit) {
            profitUnit.textContent = formatRp(profit);
            profitUnit.style.color = profit >= 0 ? 'var(--accent-green)' : '#ff6b6b';
        }
        if (marginPct) marginPct.textContent = `${margin}%`;
    };
    slider?.addEventListener('input', updateDetailSim);
    updateDetailSim();
})();
</script>
@endpush
