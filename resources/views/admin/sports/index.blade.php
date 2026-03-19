@extends('admin.layouts.admin')

@section('title', 'Gestion des sports - Admin')
@section('page-title', 'Gestion des sports')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <a href="{{ route('admin.sports.create') }}" class="btn btn-primary">+ Ajouter un sport</a>
        </div>
        
        <!-- Search -->
        <form method="GET" action="{{ route('admin.sports.index') }}" style="display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Rechercher un sport..." class="form-control" 
                   value="{{ request('search') }}" style="width: 250px;">
            <button type="submit" class="btn btn-primary">Rechercher</button>
            <a href="{{ route('admin.sports.index') }}" class="btn btn-secondary">Réinitialiser</a>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom du sport</th>
                    <th>Nombre de terrains</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sports as $sport)
                    <tr>
                        <td>#{{ $sport->id_sport }}</td>
                        <td><strong>{{ $sport->name }}</strong></td>
                        <td>{{ $sport->terrains()->count() }} terrain(s)</td>
                        <td>{{ $sport->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.sports.edit', $sport->id_sport) }}" 
                               class="btn-action btn-edit">Modifier</a>
                            
                            @if($sport->terrains()->count() == 0)
                                <form action="{{ route('admin.sports.destroy', $sport->id_sport) }}" 
                                      method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce sport ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">Supprimer</button>
                                </form>
                            @else
                                <span class="badge" style="background: #6c757d; color: white; padding: 5px 10px; border-radius: 3px; font-size: 0.8rem;">
                                    Utilisé
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top: 20px;">
            {{ $sports->links() }}
        </div>
    </div>
@endsection