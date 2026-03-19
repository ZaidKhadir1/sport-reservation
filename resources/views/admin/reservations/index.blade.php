@extends('admin.layouts.admin')

@section('title', 'Gestion des réservations - Admin')
@section('page-title', 'Gestion des réservations')

@section('content')
    <div style="margin-bottom: 20px;">
        <!-- Filters -->
        <div class="table-container" style="margin-bottom: 20px;">
            <form method="GET" action="{{ route('admin.reservations.index') }}">
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 15px;">
                    <div class="form-group">
                        <label for="search">Recherche</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               placeholder="Client ou terrain..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Statut</label>
                        <select name="status" id="status" class="form-control">
                            <option value="">Tous</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="terrain_id">Terrain</label>
                        <select name="terrain_id" id="terrain_id" class="form-control">
                            <option value="">Tous</option>
                            @foreach($terrains as $terrain)
                                <option value="{{ $terrain->id_terrain }}" 
                                    {{ request('terrain_id') == $terrain->id_terrain ? 'selected' : '' }}>
                                    {{ $terrain->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date_range">Période</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px;">
                            <input type="date" name="from_date" class="form-control" 
                                   placeholder="Du" value="{{ request('from_date') }}">
                            <input type="date" name="to_date" class="form-control" 
                                   placeholder="Au" value="{{ request('to_date') }}">
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="{{ route('admin.reservations.export') }}?{{ http_build_query(request()->all()) }}" 
                       class="btn btn-secondary">📥 Exporter CSV</a>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">Réinitialiser</a>
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                </div>
            </form>
        </div>

        <!-- Reservations Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Terrain</th>
                        <th>Date</th>
                        <th>Horaire</th>
                        <th>Statut</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td>#{{ $reservation->id_reservation }}</td>
                            <td>
                                <strong>{{ $reservation->user->name }}</strong><br>
                                <small style="color: #666;">{{ $reservation->user->email }}</small>
                            </td>
                            <td>{{ $reservation->terrain->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</td>
                            <td>{{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }}</td>
                            <td>
                                <form action="{{ route('admin.reservations.status', $reservation->id_reservation) }}" 
                                      method="POST" style="display: inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="form-control" 
                                            style="padding: 3px; width: auto; background: @if($reservation->status == 'confirmed') #d4edda @elseif($reservation->status == 'pending') #fff3cd @else #f8d7da @endif;">
                                        <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                        <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                                        <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                                    </select>
                                </form>
                            </td>
                            <td>{{ number_format($reservation->terrain->price_per_hour, 2) }} DH</td>
                            <td>
                                <a href="{{ route('admin.reservations.show', $reservation->id_reservation) }}" 
                                   class="btn-action btn-view">Voir</a>
                                
                                <form action="{{ route('admin.reservations.destroy', $reservation->id_reservation) }}" 
                                      method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?');">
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
                {{ $reservations->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection