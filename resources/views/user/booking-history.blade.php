@extends('layouts.app')

@section('title', 'Historique des réservations - SportReserve')

@section('content')
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 2.5rem;">Historique des réservations</h1>
    </div>

    <!-- Filters -->
    <div class="search-section">
        <form method="GET" action="{{ route('user.booking-history') }}">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
                <div class="form-group">
                    <label for="from_date">Du</label>
                    <input type="date" name="from_date" id="from_date" class="form-control" 
                           value="{{ request('from_date') }}">
                </div>
                
                <div class="form-group">
                    <label for="to_date">Au</label>
                    <input type="date" name="to_date" id="to_date" class="form-control" 
                           value="{{ request('to_date') }}">
                </div>
                
                <div class="form-group">
                    <label for="status">Statut</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">Tous</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmées</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulées</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="search">Recherche</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Nom du terrain" value="{{ request('search') }}">
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <a href="{{ route('user.booking-history') }}" class="btn btn-secondary">Réinitialiser</a>
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </form>
    </div>

    <!-- Results -->
    @if($bookings->isEmpty())
        <div class="card" style="text-align: center; padding: 50px;">
            <h3>Aucune réservation trouvée</h3>
            <p style="margin: 20px 0; color: #666;">
                Essayez de modifier vos filtres ou faites une nouvelle réservation.
            </p>
            <a href="{{ route('terrains.index') }}" class="btn btn-primary">
                Voir les terrains disponibles
            </a>
        </div>
    @else
        <div style="margin-top: 30px;">
            @foreach($bookings as $booking)
                <div class="card" style="margin-bottom: 15px; padding: 20px;">
                    <div style="display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center;">
                        <!-- Status -->
                        <div style="min-width: 100px;">
                            @if($booking->status == 'confirmed')
                                <span style="background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                                    Confirmée
                                </span>
                            @elseif($booking->status == 'pending')
                                <span style="background: #ffc107; color: #333; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                                    En attente
                                </span>
                            @else
                                <span style="background: #dc3545; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem;">
                                    Annulée
                                </span>
                            @endif
                        </div>

                        <!-- Details -->
                        <div>
                            <h3 style="margin-bottom: 5px;">{{ $booking->terrain->name }}</h3>
                            <p style="margin: 5px 0; color: #666;">
                                <strong>Sport:</strong> {{ $booking->terrain->sport->name }} | 
                                <strong>Date:</strong> {{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }} | 
                                <strong>Horaire:</strong> {{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }} | 
                                <strong>Prix:</strong> {{ number_format($booking->terrain->price_per_hour, 2) }} DH
                            </p>
                        </div>

                        <!-- Actions -->
                        <div>
                            <a href="{{ route('reservations.show', $booking->id_reservation) }}" 
                               class="btn btn-secondary">Détails</a>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div style="margin-top: 30px;">
                {{ $bookings->links() }}
            </div>
        </div>
    @endif
@endsection