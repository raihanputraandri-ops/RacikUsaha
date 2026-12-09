@extends('layouts.app')

@section('title', 'Jelajahi Resep — RacikUsaha')

@push('styles')
    <style>
        .recipe-hero {
            min-height: 390px;
            display: flex;
            align-items: center;
            margin-bottom: 48px;
            padding: 56px;
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            background: linear-gradient(115deg, rgba(255, 106, 42, .20), rgba(30, 32, 48, .92));
        }

        .recipe-hero h1 {
            max-width: 900px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 5vw, 4.5rem);
            font-weight: 800;
            line-height: 1.08;
        }

        .recipe-hero p {
            max-width: 1050px;
            font-size: 1.35rem;
            line-height: 1.6;
        }

        .recipe-heading {
            margin-bottom: 16px;
        }

        .recipe-heading .eyebrow {
            color: var(--accent-orange);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .recipe-heading h1 {
            margin: 4px 0 0;
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
        }

        .recipe-tools,
        .recipe-card {
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            background: var(--bg-card);
        }

        .recipe-tools {
            padding: 12px 16px;
            margin-bottom: 20px;
        }

        .quick-filter {
            width: min(100%, 290px);
            height: 36px;
            padding-left: 34px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .06);
        }

        .quick-filter-wrap {
            position: relative;
        }

        .quick-filter-wrap i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .recipe-card {
            height: 100%;
            overflow: hidden;
            transition: transform .2s ease, border-color .2s ease;
        }

        .recipe-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent-orange);
        }

        .recipe-image-wrap {
            position: relative;
            overflow: hidden;
        }

        .recipe-photo,
        .recipe-placeholder {
            display: block;
            width: 100%;
            height: 212px;
            object-fit: cover;
        }

        .recipe-placeholder {
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .05);
            font-size: 3rem;
        }

        .recipe-image-meta,
        .recipe-card-actions {
            position: absolute;
            z-index: 1;
            display: flex;
            gap: 6px;
        }

        .recipe-image-meta {
            bottom: 12px;
            left: 12px;
        }

        .recipe-image-meta span {
            padding: 4px 9px;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 999px;
            background: rgba(8, 10, 20, .82);
            color: #fff;
            font-size: .72rem;
            font-weight: 600;
        }

        .recipe-card-actions {
            top: 12px;
            right: 12px;
        }

        .recipe-icon-button {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            background: rgba(8, 10, 20, .82);
            color: #fff;
        }

        .recipe-icon-button.favorite-button {
            color: var(--accent-orange);
        }

        .recipe-icon-button.is-active {
            border-color: transparent;
            background: var(--accent-orange);
            color: #fff;
        }

        .recipe-item.is-hidden {
            display: none;
        }

        .recipe-list .recipe-card {
            display: grid;
            grid-template-columns: minmax(180px, 280px) 1fr;
        }

        .recipe-list .recipe-photo,
        .recipe-list .recipe-placeholder {
            height: 100%;
            min-height: 220px;
        }

        .recipe-category {
            display: inline-block;
            padding: 4px 10px;
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            color: var(--accent-orange);
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        @media (max-width: 767px) {
            .recipe-hero {
                min-height: 0;
                margin-bottom: 36px;
                padding: 32px 24px;
            }
            .recipe-hero h1 { font-size: 2.5rem; }
            .recipe-hero p { font-size: 1.05rem; }
            .recipe-heading h1 { font-size: 1.65rem; }
            .recipe-tools { padding: 12px; }
            .quick-filter { width: 100%; }
            .recipe-list .recipe-card { display: block; }
            .recipe-list .recipe-photo,
            .recipe-list .recipe-placeholder { height: 212px; min-height: 0; }
        }
    </style>
@endpush

@section('content')
    <section class="recipe-hero">
        <div>
            <span class="text-uppercase fw-bold" style="color: var(--accent-orange)">
                Inspirasi usaha kuliner
            </span>
            <h1 class="mt-3 mb-4">Temukan resep dan hitung estimasi modalnya</h1>
            <p class="mb-0" style="color: var(--text-secondary)">
                Jelajahi resep UMKM, lihat waktu memasak, takaran porsi, dan perkiraan biaya bahan.
            </p>
        </div>
    </section>

    <section class="recipe-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <div class="eyebrow">Eksplorasi Menu &amp; Modal</div>
            <h1>Resep terpopuler</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a
                href="{{ route('recipes.index', array_merge(request()->except('page'), ['sort' => 'newest'])) }}"
                class="btn btn-sm btn-soft rounded-pill {{ ! request('sort') || request('sort') === 'newest' ? 'is-active' : '' }}"
            >
                <i class="bi bi-clock-history me-1"></i>Terbaru
            </a>
            <a
                href="{{ route('recipes.index', array_merge(request()->except('page'), ['sort' => 'cost'])) }}"
                class="btn btn-sm btn-soft rounded-pill {{ request('sort') === 'cost' ? 'is-active' : '' }}"
            >
                <i class="bi bi-coin me-1"></i>Modal Termurah
            </a>
            <button type="button" class="btn btn-brand btn-sm rounded-pill" id="random-recipe">
                <i class="bi bi-shuffle me-1"></i>Pilihkan saya
            </button>
        </div>
    </section>

    @if ($isAdmin)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-shield-check"></i>
            <span><strong>Mode admin:</strong> semua status resep ditampilkan.</span>
        </div>
    @endif

    <section class="recipe-tools d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="quick-filter-wrap">
            <i class="bi bi-funnel"></i>
            <input
                type="search"
                id="quick-filter"
                class="form-control form-control-sm quick-filter"
                placeholder="Filter cepat di halaman ini..."
                aria-label="Filter cepat resep"
            >
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-soft rounded-pill" data-quick-filter="fast">
                <i class="bi bi-lightning me-1" style="color: var(--accent-amber)"></i>≤ 20 mnt
            </button>
            <button type="button" class="btn btn-sm btn-soft rounded-pill" data-quick-filter="budget">
                <i class="bi bi-piggy-bank me-1" style="color: var(--accent-green)"></i>Hemat ≤ 15rb
            </button>
            <button type="button" class="btn btn-sm btn-soft rounded-pill" id="favorite-filter">
                <i class="bi bi-heart me-1"></i>@auth Favorit saya @else Masuk untuk favorit @endauth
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
    </section>

    <div class="row g-4" id="recipe-grid">
        @forelse ($recipes as $recipe)
            @php
                $image = $recipe->images->sortByDesc('is_primary')->first()?->image_path;
                $imageUrl = $image
                    ? (filter_var($image, FILTER_VALIDATE_URL) ? $image : asset('storage/' . $image))
                    : null;
                $businessName = $recipe->business_name ?: $recipe->umkmProfile?->business_name;
            @endphp

            <div
                class="col-sm-6 col-lg-4 recipe-item"
                data-recipe-id="{{ $recipe->id }}"
                data-recipe-time="{{ $recipe->preparation_time }}"
                data-recipe-cost="{{ (int) round($recipe->estimated_cost_per_portion) }}"
                data-recipe-search="{{ strtolower($recipe->title . ' ' . $recipe->category->name . ' ' . $businessName) }}"
            >
                <article class="recipe-card">
                    <div class="recipe-image-wrap">
                        @if ($imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="Foto {{ $recipe->title }}"
                                class="recipe-photo"
                                loading="lazy"
                            >
                        @else
                            <div class="recipe-placeholder" aria-hidden="true">🍲</div>
                        @endif

                        <div class="recipe-card-actions">
                            <a
                                href="{{ route('recipes.show', $recipe) }}"
                                class="recipe-icon-button"
                                title="Pratinjau resep"
                                aria-label="Lihat resep {{ $recipe->title }}"
                            >
                                <i class="bi bi-eye"></i>
                            </a>
                            <button
                                type="button"
                                class="recipe-icon-button compare-button"
                                data-compare="{{ $recipe->id }}"
                                title="Bandingkan resep"
                                aria-label="Pilih {{ $recipe->title }} untuk dibandingkan"
                            >
                                <i class="bi bi-arrow-left-right"></i>
                            </button>
                            <button
                                type="button"
                                class="recipe-icon-button favorite-button"
                                data-favorite="{{ $recipe->id }}"
                                data-title="{{ $recipe->title }}"
                                title="Simpan ke favorit"
                                aria-label="Simpan {{ $recipe->title }} ke favorit"
                            >
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="recipe-image-meta">
                            <span><i class="bi bi-clock me-1" style="color: var(--accent-amber)"></i>{{ $recipe->preparation_time }} mnt</span>
                            <span><i class="bi bi-people me-1" style="color: var(--accent-green)"></i>{{ $recipe->portion }} porsi</span>
                        </div>
                    </div>

                    <div class="p-3 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="recipe-category">{{ $recipe->category->name }}</span>
                            @if ($isAdmin)
                                @php
                                    $statusLabel = [
                                        'pending' => 'Menunggu persetujuan',
                                        'published' => 'Diterbitkan',
                                        'rejected' => 'Ditolak',
                                    ];
                                @endphp
                                <span class="badge text-bg-secondary">
                                    {{ $statusLabel[$recipe->status] ?? $recipe->status }}
                                </span>
                            @endif
                        </div>

                        <h2 class="h5 fw-bold mb-1">{{ $recipe->title }}</h2>
                        <p class="small mb-3" style="color: var(--text-muted)">
                            <i class="bi bi-shop me-1" style="color: var(--accent-orange)"></i>
                            {{ $businessName ?: 'UMKM RacikUsaha' }}
                        </p>

                        <div class="mt-auto pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="small d-block" style="color: var(--text-muted)">Estimasi modal</span>
                                <strong style="color: var(--accent-orange)">
                                    Rp{{ number_format($recipe->estimated_cost_per_portion, 0, ',', '.') }}
                                </strong>
                                <span class="small" style="color: var(--text-muted)">/ porsi</span>
                            </div>
                            <div class="d-flex gap-1">
                                <a
                                    href="{{ route('recipes.show', $recipe) }}"
                                    class="btn btn-soft btn-sm rounded-pill px-2"
                                    title="Lihat estimasi resep"
                                    aria-label="Lihat estimasi resep {{ $recipe->title }}"
                                >
                                    <i class="bi bi-calculator" style="color: var(--accent-amber)"></i>
                                </a>
                                <a class="btn btn-brand btn-sm rounded-pill px-3" href="{{ route('recipes.show', $recipe) }}">
                                    Detail <i class="bi bi-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>

                        @if ($isAdmin)
                            <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                                @if ($recipe->status === 'pending')
                                    <form method="POST" action="{{ route('admin.recipes.status', $recipe) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.recipes.status', $recipe) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                @endif
                                <a class="btn btn-outline-light btn-sm" href="{{ route('admin.recipes.edit', $recipe) }}">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                            </div>
                        @endif
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="recipe-card p-5 text-center">
                    <div class="display-4 mb-3">🍽️</div>
                    <h2 class="h5">Resep belum ditemukan</h2>
                    <p class="mb-0" style="color: var(--text-secondary)">
                        Coba kata kunci atau filter yang berbeda.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="no-filter-results" class="recipe-card p-4 text-center d-none mt-4">
        <i class="bi bi-search fs-3" style="color: var(--text-muted)"></i>
        <p class="mb-0 mt-2" style="color: var(--text-muted)">Tidak ada resep yang cocok dengan filter.</p>
    </div>

    <div class="mt-5">
        {{ $recipes->links('pagination::bootstrap-5') }}
    </div>

    <script>
        (() => {
            const items = [...document.querySelectorAll('.recipe-item')];
            const favoriteButtons = [...document.querySelectorAll('[data-favorite]')];
            const compareButtons = [...document.querySelectorAll('[data-compare]')];
            const favoriteCount = document.getElementById('favorite-count');
            const favoriteFilter = document.getElementById('favorite-filter');
            const quickFilter = document.getElementById('quick-filter');
            const noResults = document.getElementById('no-filter-results');
            const favoritesKey = @json('racikusaha-favorites-' . (auth()->id() ?? 'guest'));
            const isAuthenticated = @json(auth()->check());
            const loginUrl = @json(route('login'));
            let activeQuickFilter = '';
            let showFavorites = false;
            let comparedIds = [];

            const getFavorites = () => {
                try {
                    return JSON.parse(localStorage.getItem(favoritesKey) || '[]');
                } catch {
                    return [];
                }
            };

            const updateFavorites = () => {
                const favorites = getFavorites();
                favoriteButtons.forEach((button) => {
                    const selected = favorites.includes(button.dataset.favorite);
                    button.classList.toggle('is-active', selected);
                    button.querySelector('i').className = selected ? 'bi bi-heart-fill' : 'bi bi-heart';
                });
                if (favoriteCount) favoriteCount.textContent = `${favorites.length} resep`;
            };

            const applyFilters = () => {
                const query = quickFilter?.value.trim().toLowerCase() || '';
                const favorites = getFavorites();
                let visible = 0;

                items.forEach((item) => {
                    const matchesQuery = (item.dataset.recipeSearch || '').includes(query);
                    const matchesFavorite = !showFavorites || favorites.includes(item.dataset.recipeId);
                    const cost = Number(item.dataset.recipeCost || 0);
                    const time = Number(item.dataset.recipeTime || 0);
                    const matchesQuickFilter = !activeQuickFilter
                        || (activeQuickFilter === 'fast' && time <= 20)
                        || (activeQuickFilter === 'budget' && cost <= 15000);
                    const isVisible = matchesQuery && matchesFavorite && matchesQuickFilter;

                    item.classList.toggle('is-hidden', !isVisible);
                    if (isVisible) visible++;
                });

                noResults?.classList.toggle('d-none', visible > 0);
            };

            favoriteButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    if (!isAuthenticated) {
                        window.location.href = loginUrl;
                        return;
                    }

                    const favorites = getFavorites();
                    const id = button.dataset.favorite;
                    const adding = !favorites.includes(id);
                    localStorage.setItem(
                        favoritesKey,
                        JSON.stringify(adding ? [...favorites, id] : favorites.filter((favorite) => favorite !== id))
                    );
                    updateFavorites();
                    applyFilters();
                    window.racikToast?.(
                        adding ? `"${button.dataset.title}" disimpan ke favorit!` : `"${button.dataset.title}" dihapus dari favorit.`,
                        adding ? 'bi-heart-fill' : 'bi-heart',
                        'var(--accent-orange)'
                    );
                });
            });

            quickFilter?.addEventListener('input', applyFilters);
            document.querySelectorAll('[data-quick-filter]').forEach((button) => {
                button.addEventListener('click', () => {
                    const filter = button.dataset.quickFilter;
                    activeQuickFilter = activeQuickFilter === filter ? '' : filter;
                    document.querySelectorAll('[data-quick-filter]').forEach((otherButton) => {
                        otherButton.classList.toggle('is-active', otherButton.dataset.quickFilter === activeQuickFilter);
                    });
                    applyFilters();
                });
            });

            favoriteFilter?.addEventListener('click', () => {
                if (!isAuthenticated) {
                    window.location.href = loginUrl;
                    return;
                }
                showFavorites = !showFavorites;
                favoriteFilter.classList.toggle('is-active', showFavorites);
                favoriteFilter.innerHTML = showFavorites
                    ? '<i class="bi bi-grid me-1"></i>Semua resep'
                    : '<i class="bi bi-heart me-1"></i>Favorit saya';
                applyFilters();
            });

            document.getElementById('random-recipe')?.addEventListener('click', () => {
                const visibleItems = items.filter((item) => !item.classList.contains('is-hidden'));
                if (!visibleItems.length) return;
                visibleItems[Math.floor(Math.random() * visibleItems.length)]
                    .scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            compareButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    const id = button.dataset.compare;
                    comparedIds = comparedIds.includes(id)
                        ? comparedIds.filter((selectedId) => selectedId !== id)
                        : [...comparedIds.slice(-1), id];
                    compareButtons.forEach((compareButton) => {
                        compareButton.classList.toggle('is-active', comparedIds.includes(compareButton.dataset.compare));
                    });
                });
            });

            const grid = document.getElementById('recipe-grid');
            document.getElementById('grid-view')?.addEventListener('click', (event) => {
                grid?.classList.remove('recipe-list');
                event.currentTarget.classList.add('is-active');
                document.getElementById('list-view')?.classList.remove('is-active');
            });
            document.getElementById('list-view')?.addEventListener('click', (event) => {
                grid?.classList.add('recipe-list');
                event.currentTarget.classList.add('is-active');
                document.getElementById('grid-view')?.classList.remove('is-active');
            });

            updateFavorites();
        })();
    </script>
@endsection
