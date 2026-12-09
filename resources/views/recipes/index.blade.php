@extends('layouts.app')

@section('title', 'Jelajahi Resep — RacikUsaha')

@push('styles')
    <style>
        .recipe-hero {
            padding: 38px;
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, rgba(255, 106, 42, .16), rgba(255, 255, 255, .03));
        }

        .recipe-tools,
        .recipe-card {
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            background: var(--bg-card);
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

        .recipe-photo,
        .recipe-placeholder {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .recipe-placeholder {
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .05);
            font-size: 3rem;
        }

        .category-chip {
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            padding: 7px 14px;
            color: var(--text-secondary);
            text-decoration: none;
        }

        .category-chip:hover,
        .category-chip.active {
            border-color: var(--accent-orange);
            color: var(--accent-orange);
        }
    </style>
@endpush

@section('content')
    <section class="recipe-hero mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="text-uppercase small fw-bold" style="color: var(--accent-orange)">
                    Inspirasi Usaha Kuliner
                </span>
                <h1 class="display-5 fw-bold mt-2 mb-3">Temukan resep dan hitung estimasi modalnya</h1>
                <p class="lead mb-0" style="color: var(--text-secondary)">
                    Jelajahi resep UMKM, lihat waktu memasak, takaran porsi, dan perkiraan biaya bahan.
                </p>
            </div>
        </div>
    </section>

    @if ($isAdmin)
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-shield-check"></i>
            <span><strong>Mode admin:</strong> semua status resep ditampilkan.</span>
        </div>
    @endif

    <div class="recipe-tools p-3 mb-4">
        <form action="{{ route('recipes.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <label for="recipe-search" class="visually-hidden">Cari resep</label>
                <input
                    id="recipe-search"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    class="form-control"
                    placeholder="Cari nama resep..."
                >
            </div>
            <div class="col-md-3">
                <label for="recipe-category" class="visually-hidden">Kategori resep</label>
                <select id="recipe-category" name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="recipe-sort" class="visually-hidden">Urutkan resep</label>
                <select id="recipe-sort" name="sort" class="form-select">
                    <option value="newest" @selected(! request('sort') || request('sort') === 'newest')>
                        Terbaru
                    </option>
                    <option value="cost" @selected(request('sort') === 'cost')>
                        Modal termurah
                    </option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-brand">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
            </div>
        </form>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h2 class="h4 mb-0">Daftar Resep</h2>
        <span class="small" style="color: var(--text-muted)">
            {{ $recipes->total() }} resep
        </span>
    </div>

    <div class="row g-4">
        @forelse ($recipes as $recipe)
            @php
                $image = $recipe->images->sortByDesc('is_primary')->first()?->image_path;
                $imageUrl = $image
                    ? (filter_var($image, FILTER_VALIDATE_URL) ? $image : asset('storage/' . $image))
                    : null;
                $businessName = $recipe->business_name ?: $recipe->umkmProfile?->business_name;
            @endphp

            <div class="col-md-6 col-lg-4">
                <article class="recipe-card">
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

                    <div class="p-3 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge text-bg-secondary">{{ $recipe->category->name }}</span>

                            @if ($isAdmin)
                                @php
                                    $statusLabel = [
                                        'pending' => 'Menunggu persetujuan',
                                        'published' => 'Diterbitkan',
                                        'rejected' => 'Ditolak',
                                    ];
                                @endphp
                                <span class="badge text-bg-light">
                                    {{ $statusLabel[$recipe->status] ?? $recipe->status }}
                                </span>
                            @endif
                        </div>

                        <h3 class="h5">{{ $recipe->title }}</h3>

                        <p class="small mb-3" style="color: var(--text-muted)">
                            <i class="bi bi-shop me-1"></i>
                            {{ $businessName ?: 'UMKM RacikUsaha' }}
                        </p>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="small">
                                <i class="bi bi-clock me-1"></i>{{ $recipe->preparation_time }} menit
                            </span>
                            <span class="small">
                                <i class="bi bi-people me-1"></i>{{ $recipe->portion }} porsi
                            </span>
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <span class="small d-block" style="color: var(--text-muted)">Estimasi modal</span>
                                <strong style="color: var(--accent-orange)">
                                    Rp{{ number_format($recipe->estimated_cost_per_portion, 0, ',', '.') }} / porsi
                                </strong>
                            </div>
                            <a class="btn btn-brand btn-sm" href="{{ route('recipes.show', $recipe) }}">
                                Detail
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                        @if ($isAdmin)
                            <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                                @if ($recipe->status === 'pending')
                                    <form method="POST" action="{{ route('admin.recipes.status', $recipe) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            Setujui
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.recipes.status', $recipe) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                                <a
                                    class="btn btn-outline-light btn-sm"
                                    href="{{ route('admin.recipes.edit', $recipe) }}"
                                >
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
                    <div class="display-5 mb-3">🍽️</div>
                    <h3 class="h5">Resep belum ditemukan</h3>
                    <p class="mb-0" style="color: var(--text-secondary)">
                        Coba ubah kata kunci, kategori, atau pengurutan.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $recipes->links('pagination::bootstrap-5') }}
    </div>
@endsection
