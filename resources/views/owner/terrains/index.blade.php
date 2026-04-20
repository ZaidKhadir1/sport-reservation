@extends('owner.layouts.owner')

@section('title', 'Mes terrains - Owner')
@section('page-title', 'Mes terrains')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Liste de mes terrains</h2>
    <a href="{{ route('owner.terrains.create') }}" class="btn btn-primary">+ Ajouter un terrain</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="table-container">
    @if($terrains->isEmpty())
    <p style="text-align: center; padding: 40px; color: #666;">
        Vous n'avez pas encore de terrains.<br>
        <a href="{{ route('owner.terrains.create') }}" style="color: #27ae60;">Ajoutez votre premier terrain</a>
    </p>
    @else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Sport</th>
                <th>Ville</th>
                <th>Prix/heure</th>
                <th>Réservations</th>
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
                <td><strong>{{ $terrain->name }}</strong></td>
                <td>{{ $terrain->sport->name }}</td>
                <td>{{ $terrain->city }}</td>
                <td>{{ number_format($terrain->price_per_hour, 2) }} DH</td>
                <td>{{ $terrain->reservations()->count() }}</td>
                <td>{{ $terrain->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('owner.terrains.edit', $terrain->id_terrain) }}" class="btn btn-warning" style="padding: 5px 10px;">Modifier</a>
                    <a href="{{ route('owner.terrains.time-slots', $terrain->id_terrain) }}" class="btn btn-secondary" style="padding: 5px 10px;">Créneaux</a>
                    <form action="{{ route('owner.terrains.destroy', $terrain->id_terrain) }}" method="POST" style="display: inline;"
                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce terrain ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 5px 10px;">Supprimer</button>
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
    @endif
</div>
@endsection