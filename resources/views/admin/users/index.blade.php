@extends('admin.layouts.admin')

@section('title', 'Gestion des utilisateurs - Admin')
@section('page-title', 'Gestion des utilisateurs')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Ajouter un utilisateur</a>
        </div>
        
        <!-- Search and Filter -->
        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 10px;">
            <input type="text" name="search" placeholder="Rechercher..." class="form-control" 
                   value="{{ request('search') }}" style="width: 250px;">
            
            <select name="role" class="form-control" style="width: 150px;">
                <option value="">Tous les rôles</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Propriétaire</option>
                <option value="client" {{ request('role') == 'client' ? 'selected' : '' }}>Client</option>
            </select>
            
            <button type="submit" class="btn btn-primary">Filtrer</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Réinitialiser</a>
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>#{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '—' }}</td>
                        <td>
                            <span class="badge badge-{{ $user->role }}">
                                @if($user->role == 'admin')
                                    Administrateur
                                @elseif($user->role == 'owner')
                                    Propriétaire
                                @else
                                    Client
                                @endif
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-action btn-edit">Modifier</a>
                            
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" 
                                      style="display: inline;" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div style="margin-top: 20px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection