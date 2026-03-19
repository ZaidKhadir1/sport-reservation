@extends('layouts.app')

@section('title', 'Détails de la réservation - SportReserve')

@section('content')
    <div style="margin-bottom: 30px;">
        <a href="{{ route('reservations.my') }}" class="btn btn-secondary">← Retour à mes réservations</a>
    </div>

    <div style="max-width: 800px; margin: 0 auto;">
        <div class="card" style="padding: 30px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h1 style="font-size: 2rem;">Détails de la réservation</h1>
                
                @if($reservation->status == 'confirmed')
                    <span style="background: #28a745; color: white; padding: 8px 20px; border-radius: 25px; font-size: 1rem;">
                        Confirmée
                    </span>
                @elseif($reservation->status == 'pending')
                    <span style="background: #ffc107; color: #333; padding: 8px 20px; border-radius: 25px; font-size: 1rem;">
                        En attente
                    </span>
                @else
                    <span style="background: #dc3545; color: white; padding: 8px 20px; border-radius: 25px; font-size: 1rem;">
                        Annulée
                    </span>
                @endif
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <!-- Terrain Information -->
                <div>
                    <h3 style="margin-bottom: 15px; color: #667eea;">Terrain</h3>
                    <p><strong>Nom:</strong> {{ $reservation->terrain->name }}</p>
                    <p><strong>Sport:</strong> {{ $reservation->terrain->sport->name }}</p>
                    <p><strong>Ville:</strong> {{ $reservation->terrain->city }}</p>
                    <p><strong>Adresse:</strong> {{ $reservation->terrain->address }}</p>
                    <p><strong>Propriétaire:</strong> {{ $reservation->terrain->owner->name }}</p>
                </div>

                <!-- Reservation Details -->
                <div>
                    <h3 style="margin-bottom: 15px; color: #667eea;">Réservation</h3>
                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</p>
                    <p><strong>Horaire:</strong> {{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }}</p>
                    <p><strong>Durée:</strong> 1 heure</p>
                    <p><strong>Prix:</strong> {{ number_format($reservation->terrain->price_per_hour, 2) }} DH</p>
                    <p><strong>Réservé le:</strong> {{ $reservation->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>

            @if($reservation->status == 'confirmed' && \Carbon\Carbon::parse($reservation->date)->isFuture())
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center;">
                    <form action="{{ route('reservations.cancel', $reservation->id_reservation) }}" method="POST"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger" style="padding: 12px 30px;">Annuler cette réservation</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection