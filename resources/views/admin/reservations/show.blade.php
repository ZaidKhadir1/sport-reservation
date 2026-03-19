@extends('admin.layouts.admin')

@section('title', 'Détails de la réservation - Admin')
@section('page-title', 'Détails de la réservation #' . $reservation->id_reservation)

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Main Info -->
        <div class="table-container">
            <h3 style="margin-bottom: 20px;">Informations de la réservation</h3>
            
            <table style="width: 100%;">
                <tr>
                    <th style="width: 200px;">ID Réservation</th>
                    <td>#{{ $reservation->id_reservation }}</td>
                </tr>
                <tr>
                    <th>Statut</th>
                    <td>
                        @php
                            $statusColor = $reservation->status == 'confirmed' ? '#27ae60' : ($reservation->status == 'pending' ? '#f39c12' : '#e74c3c');
                        @endphp
                        <span class="badge" style="background-color: {{ $statusColor }}; color: white; padding: 5px 15px;">
                            @if($reservation->status == 'confirmed') Confirmée
                            @elseif($reservation->status == 'pending') En attente
                            @else Annulée
                            @endif
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Date</th>
                    <td>{{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <th>Horaire</th>
                    <td>{{ substr($reservation->timeSlot->start_time, 0, 5) }} - {{ substr($reservation->timeSlot->end_time, 0, 5) }}</td>
                </tr>
                <tr>
                    <th>Prix</th>
                    <td>{{ number_format($reservation->terrain->price_per_hour, 2) }} DH</td>
                </tr>
                <tr>
                    <th>Réservé le</th>
                    <td>{{ $reservation->created_at->format('d/m/Y à H:i') }}</td>
                </tr>
            </table>
        </div>

        <!-- Client Info -->
        <div class="table-container">
            <h3 style="margin-bottom: 20px;">Client</h3>
            
            <table style="width: 100%;">
                <tr>
                    <th style="width: 100px;">Nom</th>
                    <td>{{ $reservation->user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $reservation->user->email }}</td>
                </tr>
                <tr>
                    <th>Téléphone</th>
                    <td>{{ $reservation->user->phone ?? 'Non renseigné' }}</td>
                </tr>
            </table>
        </div>

        <!-- Terrain Info -->
        <div class="table-container" style="grid-column: 1/-1;">
            <h3 style="margin-bottom: 20px;">Terrain</h3>
            
            <table style="width: 100%;">
                <tr>
                    <th style="width: 200px;">Nom</th>
                    <td>{{ $reservation->terrain->name }}</td>
                </tr>
                <tr>
                    <th>Sport</th>
                    <td>{{ $reservation->terrain->sport->name }}</td>
                </tr>
                <tr>
                    <th>Ville</th>
                    <td>{{ $reservation->terrain->city }}</td>
                </tr>
                <tr>
                    <th>Adresse</th>
                    <td>{{ $reservation->terrain->address }}</td>
                </tr>
                <tr>
                    <th>Propriétaire</th>
                    <td>{{ $reservation->terrain->owner->name }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Actions -->
    <div style="margin-top: 30px; display: flex; gap: 10px;">
        <form action="{{ route('admin.reservations.status', $reservation->id_reservation) }}" method="POST" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="confirmed">
            <button type="submit" class="btn btn-success" 
                    @if($reservation->status == 'confirmed') disabled @endif>
                ✓ Marquer comme confirmée
            </button>
        </form>
        
        <form action="{{ route('admin.reservations.status', $reservation->id_reservation) }}" method="POST" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="cancelled">
            <button type="submit" class="btn btn-danger"
                    @if($reservation->status == 'cancelled') disabled @endif>
                ✗ Annuler la réservation
            </button>
        </form>
        
        <form action="{{ route('admin.reservations.destroy', $reservation->id_reservation) }}" 
              method="POST" style="display: inline;" 
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">🗑️ Supprimer</button>
        </form>
    </div>
@endsection