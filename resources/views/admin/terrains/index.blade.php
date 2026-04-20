@extends('admin.layouts.admin')

@section('title', 'Gestion des terrains - Admin')
@section('page-title', 'Gestion des terrains')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <a href="{{ route('admin.terrains.create') }}" class="btn btn-primary">+ Ajouter un terrain</a>
    </div>

    <!-- Search and Filter -->
    <form method="GET" action="{{ route('admin.terrains.index') }}" style="display: flex; gap: 10px;">
        <input type="text" name="search" placeholder="Rechercher..." class="form-control"
            value="{{ request('search') }}" style="width: 200px;">

        <select name="sport" class="form-control" style="width: 150px;">
            <option value="">Tous sports</option>
            @foreach($sports as $sport)
            <option value="{{ $sport->id_sport }}" {{ request('sport') == $sport->id_sport ? 'selected' : '' }}>
                {{ $sport->name }}
            </option>
            @endforeach
        </select>

        <select name="city" class="form-control" style="width: 150px;">
            <option value="">Toutes villes</option>
            @foreach($cities as $city)
            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                {{ $city }}
            </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">Filtrer</button>
        <a href="{{ route('admin.terrains.index') }}" class="btn btn-secondary">Réinitialiser</a>
    </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Sport</th>
                <th>Ville</th>
                <th>Prix/heure</th>
                <th>Propriétaire</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($terrains as $terrain)
            <tr>
                <td>#{{ $terrain->id_terrain }}</td>
                <td>
                    @if($terrain->image)
                    <img src="{{ asset('storage/' . $terrain->image) }}"
                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                    @else
                    <div style="width: 50px; height: 50px; background: #ddd; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                        ⚽
                    </div>
                    @endif
                </td>
                <td>{{ $terrain->name }}</td>
                <td>{{ $terrain->sport->name }}</td>
                <td>{{ $terrain->city }}</td>
                <td>{{ number_format($terrain->price_per_hour, 2) }} DH</td>
                <td>{{ $terrain->owner->name }}</td>
                <td>{{ $terrain->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.terrains.time-slots', $terrain->id_terrain) }}"
                        class="btn-action" style="background: #3498db; color: white; padding: 5px 10px;">⏰ Créneaux</a>
                    <a href="{{ route('admin.terrains.edit', $terrain->id_terrain) }}"
                        class="btn-action btn-edit">Modifier</a>

                    <form action="{{ route('admin.terrains.destroy', $terrain->id_terrain) }}"
                        method="POST" style="display: inline;"
                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce terrain ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $terrains->links() }}
    </div>
</div>
@endsection