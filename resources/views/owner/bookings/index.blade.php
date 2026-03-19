@extends('owner.layouts.owner')

@section('title', 'Réservations - Owner')
@section('page-title', 'Réservations de mes terrains')

@section('content')
<!-- Filters -->
<div class="table-container" style="margin-bottom: 20px;">
    <form method="GET" action="{{ route('owner.bookings.index') }}">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
            <div class="form-group">
                <label>Statut</label>
                <select name="status" class="form-control">
                    <option value="">Tous</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>

            <div class="form-group">
                <label>Terrain</label>
                <select name="terrain_id" class="form-control">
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
                <label>Du</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>

            <div class="form-group">
                <label>Au</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px;">
            <a href="{{ route('owner.bookings.index') }}" class="btn btn-secondary">Réinitialiser</a>
            <button type="submit" class="btn btn-primary">Filtrer</button>
        </div>
    </form>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif

<!-- Bookings List -->
<div class="table-container">
    @if($bookings->isEmpty())
    <p style="text-align: center; padding: 40px; color: #666;">Aucune réservation trouvée.</p>
    @else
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
            @foreach($bookings as $booking)
            <tr>
                <td>#{{ $booking->id_reservation }}</td>
                <td>
                    <strong>{{ $booking->user->name }}</strong><br>
                    <small>{{ $booking->user->email }}</small>
                </td>
                <td>{{ $booking->terrain->name }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</td>
                <td>{{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}</td>
                
                <!-- UPDATED: Status column with email indicator -->
                <td>
                    <div style="text-align: center;">
                        <span style="display: inline-block; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem;
                                      @if($booking->status == 'confirmed') background: #d4edda; color: #155724;
                                      @elseif($booking->status == 'pending') background: #fff3cd; color: #856404;
                                      @else background: #f8d7da; color: #721c24;
                                      @endif">
                            @if($booking->status == 'confirmed') ✓ Confirmée
                            @elseif($booking->status == 'pending') ⏳ En attente
                            @else ✗ Annulée
                            @endif
                        </span>
                        
                        <!-- Email indicator for confirmed/cancelled bookings -->
                        @if($booking->status == 'confirmed' || $booking->status == 'cancelled')
                        <br>
                        <small style="color: #3498db; font-size: 0.7rem; display: inline-block; margin-top: 3px;">
                            📧 Email envoyé au client
                        </small>
                        @endif
                    </div>
                </td>
                
                <td>{{ number_format($booking->terrain->price_per_hour, 2) }} DH</td>
                <td>
                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                        <a href="{{ route('owner.bookings.show', $booking->id_reservation) }}"
                            class="btn btn-secondary" style="padding: 3px 8px; font-size: 0.8rem;">Voir</a>

                        @if($booking->status != 'confirmed')
                        <form action="{{ route('owner.bookings.confirm', $booking->id_reservation) }}"
                            method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success"
                                style="padding: 3px 8px; font-size: 0.8rem; background: #27ae60; color: white; border: none; border-radius: 3px; cursor: pointer;"
                                onclick="return confirm('Confirmer cette réservation ? Un email sera envoyé au client.')">
                                ✓ Confirmer
                            </button>
                        </form>
                        @endif

                        @if($booking->status == 'confirmed')
                        <form action="{{ route('owner.bookings.pending', $booking->id_reservation) }}"
                            method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-warning"
                                style="padding: 3px 8px; font-size: 0.8rem; background: #f39c12; color: white; border: none; border-radius: 3px; cursor: pointer;"
                                onclick="return confirm('Remettre cette réservation en attente ?')">
                                ⏳ En attente
                            </button>
                        </form>
                        @endif

                        @if($booking->status != 'cancelled')
                        <form action="{{ route('owner.bookings.cancel', $booking->id_reservation) }}"
                            method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-danger"
                                style="padding: 3px 8px; font-size: 0.8rem; background: #e74c3c; color: white; border: none; border-radius: 3px; cursor: pointer;"
                                onclick="return confirm('Annuler cette réservation ? Un email sera envoyé au client.')">
                                ✗ Annuler
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top: 20px;">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection