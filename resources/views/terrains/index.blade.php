@extends('layouts.app')

@section('title', 'Terrains disponibles - SportReserve')

@push('styles')
<style>
    /* Hero section */
    .page-hero {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 50px 40px;
        margin-bottom: 40px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .page-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 1200'%3E%3Cpath fill='rgba(255,255,255,0.05)' d='M0,0 L1200,1200 M1200,0 L0,1200' stroke-width='2'/%3E%3C/svg%3E");
        background-repeat: repeat;
        pointer-events: none;
    }

    .page-hero h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        position: relative;
        z-index: 1;
    }

    .page-hero p {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    /* Barre de filtres */
    .filter-bar {
        background: white;
        border-radius: 60px;
        padding: 10px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        flex: 1;
    }

    .filter-group .form-control {
        border: 1px solid #e0e0e0;
        border-radius: 40px;
        padding: 10px 20px;
        min-width: 180px;
        transition: all 0.3s ease;
    }

    .filter-group .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .sort-select {
        border: 1px solid #e0e0e0;
        border-radius: 40px;
        padding: 10px 20px;
        background: white;
        cursor: pointer;
    }

    .btn-filter {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 40px;
        padding: 10px 25px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-reset {
        background: #f0f0f0;
        color: #666;
        border: none;
        border-radius: 40px;
        padding: 10px 25px;
        transition: all 0.3s ease;
    }

    .btn-reset:hover {
        background: #e0e0e0;
    }

    /* Résultats */
    .results-count {
        margin-bottom: 25px;
        color: #666;
        font-size: 0.9rem;
    }

    .results-count strong {
        color: #667eea;
        font-size: 1.1rem;
    }

    /* Grille des terrains */
    .terrain-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    /* Carte terrain */
    .terrain-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }

    .terrain-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 40px rgba(0, 0, 0, 0.15);
    }

    /* Badge sport */
    .sport-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
        color: white;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
        z-index: 2;
    }

    .sport-badge i {
        margin-right: 5px;
    }

    /* Image */
    .terrain-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .terrain-card:hover .terrain-image {
        transform: scale(1.05);
    }

    .image-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-placeholder i {
        font-size: 60px;
        color: white;
        opacity: 0.5;
    }

    /* Contenu */
    .terrain-content {
        padding: 20px;
    }

    .terrain-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 12px;
        color: #333;
    }

    .terrain-details {
        margin-bottom: 15px;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        color: #666;
        font-size: 0.9rem;
    }

    .detail-item i {
        width: 20px;
        color: #667eea;
    }

    .rating {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 12px 0;
    }

    .stars {
        color: #ffc107;
        letter-spacing: 2px;
    }

    .price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #28a745;
        margin: 12px 0;
    }

    .price small {
        font-size: 0.8rem;
        font-weight: normal;
        color: #888;
    }

    .btn-book {
        display: block;
        width: 100%;
        text-align: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px;
        border-radius: 40px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 15px;
    }

    .btn-book:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    /* Pagination */
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .pagination {
        display: flex;
        gap: 8px;
        list-style: none;
    }

    .pagination li a,
    .pagination li span {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 8px;
        background: white;
        color: #667eea;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .pagination li.active span {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .pagination li a:hover {
        background: #667eea;
        color: white;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px;
        background: white;
        border-radius: 20px;
    }

    .empty-state i {
        font-size: 60px;
        color: #ccc;
        margin-bottom: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-hero {
            padding: 30px 20px;
        }

        .page-hero h1 {
            font-size: 1.8rem;
        }

        .filter-bar {
            border-radius: 20px;
            padding: 15px;
        }

        .filter-group {
            flex-direction: column;
            width: 100%;
        }

        .filter-group .form-control {
            width: 100%;
        }

        .terrain-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<div class="page-hero">
    <h1><i class="fas fa-map-marked-alt"></i> Terrains disponibles</h1>
    <p>Découvrez notre sélection de terrains de sport de qualité</p>
</div>

<!-- Barre de filtres -->
<div class="filter-bar">
    <form action="{{ route('terrains.index') }}" method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; flex: 1; align-items: center;">
        <div class="filter-group">
            <input type="text" name="search" class="form-control"
                placeholder="Rechercher un terrain..."
                value="{{ request('search') }}"
                style="flex: 1; min-width: 200px;">

            <select name="sport" class="form-control" style="min-width: 150px;">
                <option value="">Tous les sports</option>
                @foreach($sports as $sport)
                <option value="{{ $sport->id_sport }}" {{ request('sport') == $sport->id_sport ? 'selected' : '' }}>
                    {{ $sport->name }}
                </option>
                @endforeach
            </select>

            <select name="city" class="form-control" style="min-width: 150px;">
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

            <button type="submit" class="btn-filter">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <a href="{{ route('terrains.index') }}" class="btn-reset">
                <i class="fas fa-sync-alt"></i>
            </a>
        </div>
    </form>
</div>

<!-- Résultats -->
<div class="results-count">
    <i class="fas fa-list"></i> <strong>{{ $terrains->total() }}</strong> terrain(s) trouvé(s)
</div>

<!-- Grille des terrains -->
<div class="terrain-grid">
    @forelse($terrains as $terrain)
    @php
    $avgRating = $terrain->reviews->avg('rating');
    $reviewsCount = $terrain->reviews->count();
    @endphp
    <div class="terrain-card">
        <span class="sport-badge">
            <i class="fas fa-tag"></i> {{ $terrain->sport->name }}
        </span>

        @if($terrain->image)
        <img src="{{ asset('storage/' . $terrain->image) }}"
            alt="{{ $terrain->name }}"
            class="terrain-image">
        @else
        <div class="image-placeholder">
            <i class="fas fa-futbol"></i>
        </div>
        @endif

        <div class="terrain-content">
            <h3 class="terrain-title">{{ $terrain->name }}</h3>

            <div class="terrain-details">
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $terrain->city }}</span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-location-dot"></i>
                    <span>{{ Str::limit($terrain->address, 40) }}</span>
                </div>
            </div>

            <div class="rating">
                <div class="stars">
                    @if($avgRating)
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <=round($avgRating))
                        <i class="fas fa-star"></i>
                        @else
                        <i class="far fa-star"></i>
                        @endif
                        @endfor
                        <span style="margin-left: 8px; color: #666;">({{ number_format($avgRating, 1) }})</span>
                        @else
                        @for($i = 1; $i <= 5; $i++)
                            <i class="far fa-star"></i>
                            @endfor
                            <span style="margin-left: 8px; color: #999;">Aucun avis</span>
                            @endif
                </div>
            </div>

            <div class="price">
                <i class="fas fa-dollar-sign"></i> {{ number_format($terrain->price_per_hour, 2) }} DH
                <small>/heure</small>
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
        <a href="{{ route('terrains.index') }}" class="btn-filter" style="display: inline-block; margin-top: 15px;">
            <i class="fas fa-sync-alt"></i> Réinitialiser les filtres
        </a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="pagination-container">
    {{ $terrains->links() }}
</div>
@endsection