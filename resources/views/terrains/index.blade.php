@extends('layouts.app')

@section('title', 'Terrains disponibles - SportReserve')

@section('content')
<div class="header-with-filter">
    <h1 style="font-size: 2.5rem; margin-bottom: 20px;">Terrains disponibles</h1>

    <!-- Sort Options -->
    <div style="margin-bottom: 20px; display: flex; justify-content: flex-end;">
        <form action="{{ route('terrains.index') }}" method="GET" style="display: flex; gap: 10px;">
            @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
            @if(request('sport')) <input type="hidden" name="sport" value="{{ request('sport') }}"> @endif
            @if(request('city')) <input type="hidden" name="city" value="{{ request('city') }}"> @endif

            <select name="sort" class="form-control" style="width: 200px;" onchange="this.form.submit()">
                <option value="">Trier par</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix: croissant</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix: décroissant</option>
                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom: A à Z</option>
            </select>
        </form>
    </div>
</div>

<!-- Filters -->
<div class="search-section">
    <form action="{{ route('terrains.index') }}" method="GET" class="search-form">
        <div class="form-group">
            <input type="text" name="search" class="form-control"
                placeholder="Rechercher par nom ou ville..."
                value="{{ request('search') }}">
        </div>
        <div class="form-group">
            <select name="sport" class="form-control">
                <option value="">Tous les sports</option>
                @foreach($sports as $sport)
                <option value="{{ $sport->id_sport }}"
                    {{ request('sport') == $sport->id_sport ? 'selected' : '' }}>
                    {{ $sport->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <select name="city" class="form-control">
                <option value="">Toutes les villes</option>
                @foreach($cities as $city)
                <option value="{{ $city }}"
                    {{ request('city') == $city ? 'selected' : '' }}>
                    {{ $city }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filtrer</button>
        <a href="{{ route('terrains.index') }}" class="btn btn-secondary">Réinitialiser</a>
    </form>
</div>

<!-- Results Count -->
<p style="margin-bottom: 20px; color: #666;">
    {{ $terrains->total() }} terrain(s) trouvé(s)
</p>

<!-- Terrains Grid -->
<div class="grid">
    @forelse($terrains as $terrain)
    <div class="card">
        <div style="height: 150px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px 10px 0 0; margin: -20px -20px 20px -20px; padding: 20px;">
            <h3 style="color: white; margin: 0;">{{ $terrain->name }}</h3>
            <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0 0;">
                {{ $terrain->sport->name }}
            </p>
        </div>

        <div style="margin-bottom: 15px;">
            <p style="margin: 5px 0;">
                <i class="fas fa-city" style="color: #667eea; width: 20px;"></i>
                <strong>Ville:</strong> {{ $terrain->city }}
            </p>
            <p style="margin: 5px 0;">
                <i class="fas fa-dollar-sign" style="color: #667eea; width: 20px;"></i>
                <strong>Prix:</strong> {{ number_format($terrain->price_per_hour, 2) }} DH/heure
            </p>
            <p style="margin: 5px 0;">
                <i class="fas fa-star" style="color: #667eea; width: 20px;"></i>
                <strong>Note:</strong>
                @php
                $avgRating = $terrain->reviews->avg('rating');
                @endphp
                @if($avgRating)
                <span style="color: #ffc107;">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <=round($avgRating))
                        <i class="fas fa-star"></i>
                        @else
                        <i class="far fa-star"></i>
                        @endif
                        @endfor
                </span>
                {{ number_format($avgRating, 1) }}/5
                ({{ $terrain->reviews->count() }} avis)
                @else
                <span style="color: #999;"><i class="far fa-star"></i> Pas encore d'avis</span>
                @endif
            </p>
        </div>

        <a href="{{ route('terrains.show', $terrain->id_terrain) }}"
            class="btn btn-primary"
            style="width: 100%; text-align: center; text-decoration: none;">
            Voir disponibilités
        </a>
    </div>
    @empty
    <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
        <h3>Aucun terrain trouvé</h3>
        <p>Essayez de modifier vos critères de recherche.</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div style="margin-top: 40px;">
    {{ $terrains->links() }}
</div>
@endsection