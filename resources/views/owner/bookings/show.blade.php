@extends('owner.layouts.owner')

@section('title', 'Détails de la réservation - Owner')
@section('page-title', 'Détails de la réservation #' . $booking->id_reservation)

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('owner.bookings.index') }}" class="btn btn-secondary">← Retour aux réservations</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Main Info -->
        <div class="table-container">
            <h3 style="margin-bottom: 20px;">Informations de la réservation</h3>
            
            <table style="width: 100%;">
                <tr>
                    <th style="width: 200px; padding: 10px;">ID Réservation</th>
                    <td style="padding: 10px;">#{{ $booking->id_reservation }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Statut</th>
                    <td style="padding: 10px;">
                        <span style="display: inline-block; padding: 5px 15px; border-radius: 20px; 
                            @if($booking->status == 'confirmed') background: #d4edda; color: #155724;
                            @elseif($booking->status == 'pending') background: #fff3cd; color: #856404;
                            @else background: #f8d7da; color: #721c24;
                            @endif">
                            @if($booking->status == 'confirmed') Confirmée
                            @elseif($booking->status == 'pending') En attente
                            @else Annulée
                            @endif
                        </span>
                    </td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Date</th>
                    <td style="padding: 10px;">{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Horaire</th>
                    <td style="padding: 10px;">{{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Prix</th>
                    <td style="padding: 10px;"><strong>{{ number_format($booking->terrain->price_per_hour, 2) }} DH</strong></td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Réservé le</th>
                    <td style="padding: 10px;">{{ $booking->created_at->format('d/m/Y à H:i') }}</td>
                </tr>
            </table>
        </div>

        <!-- Client Info -->
        <div class="table-container">
            <h3 style="margin-bottom: 20px;">Informations client</h3>
            
            <table style="width: 100%;">
                <tr>
                    <th style="width: 100px; padding: 10px;">Nom</th>
                    <td style="padding: 10px;"><strong>{{ $booking->user->name }}</strong></td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Email</th>
                    <td style="padding: 10px;">{{ $booking->user->email }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Téléphone</th>
                    <td style="padding: 10px;">{{ $booking->user->phone ?? 'Non renseigné' }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Client depuis</th>
                    <td style="padding: 10px;">{{ $booking->user->created_at->format('d/m/Y') }}</td>
                </tr>
            </table>
        </div>

        <!-- Terrain Info -->
        <div class="table-container" style="grid-column: 1/-1;">
            <h3 style="margin-bottom: 20px;">Informations du terrain</h3>
            
            <table style="width: 100%;">
                <tr>
                    <th style="width: 200px; padding: 10px;">Nom</th>
                    <td style="padding: 10px;"><strong>{{ $booking->terrain->name }}</strong></td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Sport</th>
                    <td style="padding: 10px;">{{ $booking->terrain->sport->name }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Ville</th>
                    <td style="padding: 10px;">{{ $booking->terrain->city }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Adresse</th>
                    <td style="padding: 10px;">{{ $booking->terrain->address }}</td>
                </tr>
                <tr>
                    <th style="padding: 10px;">Propriétaire</th>
                    <td style="padding: 10px;">{{ $booking->terrain->owner->name }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Actions -->
    <div style="margin-top: 30px; display: flex; gap: 10px; justify-content: center;">
        @if($booking->status != 'confirmed')
            <form action="{{ route('owner.bookings.confirm', $booking->id_reservation) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success" 
                        style="padding: 12px 25px; font-size: 1rem; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer;"
                        onclick="return confirm('Confirmer cette réservation ?')">
                    ✓ Confirmer la réservation
                </button>
            </form>
        @endif
        
        @if($booking->status == 'confirmed')
            <form action="{{ route('owner.bookings.pending', $booking->id_reservation) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-warning" 
                        style="padding: 12px 25px; font-size: 1rem; background: #f39c12; color: white; border: none; border-radius: 5px; cursor: pointer;"
                        onclick="return confirm('Remettre cette réservation en attente ?')">
                    ⏳ Remettre en attente
                </button>
            </form>
        @endif
        
        @if($booking->status != 'cancelled')
            <form action="{{ route('owner.bookings.cancel', $booking->id_reservation) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-danger" 
                        style="padding: 12px 25px; font-size: 1rem; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer;"
                        onclick="return confirm('Annuler cette réservation ?')">
                    ✗ Annuler la réservation
                </button>
            </form>
        @endif
        
        <a href="{{ route('owner.bookings.index') }}" class="btn btn-secondary" 
           style="padding: 12px 25px; font-size: 1rem; background: #6c757d; color: white; text-decoration: none; border-radius: 5px;">
            Retour à la liste
        </a>
    </div>
@endsection