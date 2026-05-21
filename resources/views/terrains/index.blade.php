@extends('layouts.app')

@section('title', 'Terrains disponibles - SportReserve')

@push('styles')
<style>
    /* ── HERO ── */
    .hero-terrains {
        background: var(--navy);
        border-radius: var(--radius-2xl);
        padding: 48px 40px;
        margin-bottom: 40px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .hero-terrains::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 50% at 15% 60%, rgba(0, 102, 255, 0.18) 0%, transparent 70%),
            radial-gradient(ellipse 50% 40% at 85% 30%, rgba(0, 102, 255, 0.12) 0%, transparent 60%);
        pointer-events: none;
    }

    .hero-terrains h1 {
        font-size: 2.2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
        position: relative;
        z-index: 1;
    }

    .hero-terrains p {
        font-size: 15px;
        color: var(--navy-200);
        max-width: 550px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* ── FILTER BAR ── */
    .filter-bar {
        background: var(--white);
        border-radius: var(--radius-lg);
        border: 1px solid var(--gray-200);
        padding: 12px 16px;
        margin-bottom: 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        flex: 1;
    }

    .filter-group .form-control {
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        padding: 9px 16px;
        min-width: 170px;
        font-size: 14px;
        transition: all 0.15s;
    }

    .filter-group .form-control:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
        outline: none;
    }

    .sort-select {
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        padding: 9px 16px;
        background: var(--white);
        font-size: 14px;
        cursor: pointer;
    }

    .btn-filter {
        background: var(--blue);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        padding: 9px 22px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.15s;
    }

    .btn-filter:hover {
        background: var(--blue-dark);
    }

    .btn-reset {
        background: var(--gray-100);
        color: var(--gray-600);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-md);
        padding: 9px 22px;
        font-weight: 500;
        transition: all 0.15s;
    }

    .btn-reset:hover {
        background: var(--gray-200);
    }

    /* ── RESULT COUNT ── */
    .result-count {
        font-size: 13px;
        color: var(--gray-500);
        margin-bottom: 20px;
    }

    .result-count strong {
        color: var(--blue);
        font-weight: 700;
    }

    /* ── TERRAIN GRID ── */
    .terrain-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 24px;
        margin-bottom: 48px;
    }

    .terrain-card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .terrain-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    /* sport badge */
    .sport-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(6px);
        color: #fff;
        padding: 4px 12px;
        border-radius: 40px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.3px;
        z-index: 2;
    }

    .sport-badge i {
        font-size: 10px;
        margin-right: 4px;
    }

    /* image */
    .terrain-img {
        width: 100%;
        height: 190px;
        object-fit: cover;
        display: block;
    }

    .img-placeholder {
        width: 100%;
        height: 190px;
        background: var(--navy);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .img-placeholder i {
        font-size: 48px;
        color: rgba(255, 255, 255, 0.15);
    }

    /* content */
    .terrain-content {
        padding: 18px 20px;
    }

    .terrain-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--gray-900);
        margin-bottom: 12px;
    }

    .details-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        font-size: 13px;
        color: var(--gray-500);
    }

    .details-row i {
        width: 18px;
        color: var(--blue);
    }

    .rating {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 12px 0;
    }

    .stars {
        color: #f59e0b;
        font-size: 12px;
        letter-spacing: 2px;
    }

    .price {
        font-size: 18px;
        font-weight: 700;
        color: var(--green);
        margin: 12px 0;
    }

    .price small {
        font-size: 12px;
        font-weight: 400;
        color: var(--gray-400);
    }

    .btn-book {
        display: block;
        width: 100%;
        text-align: center;
        background: var(--blue);
        color: #fff;
        padding: 11px;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 14px;
        transition: background 0.15s;
        margin-top: 16px;
    }

    .btn-book:hover {
        background: var(--blue-dark);
    }

    /* pagination */
    .pagination-wrap {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .pagination {
        display: flex;
        gap: 8px;
        list-style: none;
    }

    .pagination a,
    .pagination span {
        display: inline-block;
        padding: 7px 12px;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-sm);
        color: var(--gray-600);
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.15s;
    }

    .pagination a:hover {
        border-color: var(--blue);
        background: var(--blue-light);
        color: var(--blue);
    }

    .pagination .active span {
        background: var(--blue);
        border-color: var(--blue);
        color: #fff;
    }

    /* empty state */
    .empty-state {
        text-align: center;
        padding: 56px 24px;
        background: var(--white);
        border-radius: var(--radius-xl);
        border: 1px solid var(--gray-200);
    }

    .empty-state i {
        font-size: 48px;
        color: var(--gray-300);
        margin-bottom: 16px;
    }

    .empty-state h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 14px;
        color: var(--gray-400);
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .hero-terrains {
            padding: 32px 20px;
        }

        .hero-terrains h1 {
            font-size: 1.8rem;
        }

        .filter-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-group {
            flex-direction: column;
            width: 100%;
        }

        .filter-group .form-control {
            width: 100%;
        }

        .btn-filter,
        .btn-reset {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="hero-terrains">
    <h1>Terrains disponibles</h1>
    <p>Trouvez le terrain idéal près de chez vous et réservez en quelques clics</p>
</div>

<div class="filter-bar">
    <form action="{{ route('terrains.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 16px; flex: 1; align-items: center;">
        <div class="filter-group">
            <input type="text" name="search" class="form-control"
                placeholder="Nom du terrain ou ville"
                value="{{ request('search') }}">
            <select name="sport" class="form-control">
                <option value="">Tous les sports</option>
                @foreach($sports as $sport)
                <option value="{{ $sport->id_sport }}" {{ request('sport') == $sport->id_sport ? 'selected' : '' }}>
                    {{ $sport->name }}
                </option>
                @endforeach
            </select>
            <select name="city" class="form-control">
                <option value="">Toutes les villes</option>
                @foreach($cities as $city)
                <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                    {{ $city }}
                </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <select name="sort" class="sort-select" onchange="this.form.submit()">
                <option value="">Trier par</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom A-Z</option>
            </select>
            <button type="submit" class="btn-filter">Filtrer</button>
            <a href="{{ route('terrains.index') }}" class="btn-reset">Réinitialiser</a>
        </div>
    </form>
</div>

<div class="result-count">
    <i class="fas fa-map-marker-alt" style="margin-right: 6px;"></i>
    <strong>{{ $terrains->total() }}</strong> terrain(s) trouvé(s)
</div>

<div class="terrain-grid">
    @forelse($terrains as $terrain)
    @php
    $avgRating = $terrain->reviews->avg('rating');
    $reviewsCount = $terrain->reviews->count();
    @endphp
    <div class="terrain-card" style="position: relative;">
        <span class="sport-badge">
            <i class="fas fa-tag"></i> {{ $terrain->sport->name }}
        </span>

        @if($terrain->image)
        <img src="{{ asset('storage/' . $terrain->image) }}" class="terrain-img" alt="{{ $terrain->name }}">
        @else
        <div class="img-placeholder">
            <i class="fas fa-futbol"></i>
        </div>
        @endif

        <div class="terrain-content">
            <h3 class="terrain-title">{{ $terrain->name }}</h3>
            <div class="details-row">
                <i class="fas fa-map-marker-alt"></i> {{ $terrain->city }}
            </div>
            <div class="details-row">
                <i class="fas fa-location-dot"></i> {{ Str::limit($terrain->address, 40) }}
            </div>

            <div class="rating">
                <div class="stars">
                    @php
                    $fullStars = floor($avgRating);
                    $halfStar = ($avgRating - $fullStars) >= 0.5;
                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                    @endphp

                    @for($i = 1; $i <= $fullStars; $i++)
                        <i class="fas fa-star" style="color: #f59e0b;"></i>
                        @endfor

                        @if($halfStar)
                        <i class="fas fa-star-half-alt" style="color: #f59e0b;"></i>
                        @endif

                        @for($i = 1; $i <= $emptyStars; $i++)
                            <i class="far fa-star" style="color: #cbd5e1;"></i>
                            @endfor

                            @if($avgRating)
                            <span style="margin-left: 8px; color: var(--gray-600); font-size: 13px;">
                                ({{ number_format($avgRating, 1) }})
                            </span>
                            @else
                            <span style="margin-left: 8px; color: var(--gray-400); font-size: 13px;">
                                Aucun avis
                            </span>
                            @endif
                </div>
            </div>

            <div class="price">
                <i class="fas fa-dollar-sign"></i> {{ number_format($terrain->price_per_hour, 2) }} DH
                <small>/ heure</small>
            </div>

            <a href="{{ route('terrains.show', $terrain->id_terrain) }}" class="btn-book">
                <i class="fas fa-calendar-check"></i> Voir disponibilités
            </a>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-frown"></i>
        <h3>Aucun terrain trouvé</h3>
        <p>Essayez de modifier vos critères de recherche</p>
        <a href="{{ route('terrains.index') }}" class="btn-filter">Réinitialiser les filtres</a>
    </div>
    @endforelse
</div>

@if($terrains->hasPages())
<div class="pagination-wrap">
    {{ $terrains->links() }}
</div>
@endif
@endsection