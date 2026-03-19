@extends('owner.layouts.owner')

@section('title', 'Dashboard - Owner')
@section('page-title', 'Tableau de bord')

@section('content')
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Mes terrains</h3>
            <div class="stat-number">{{ $totalTerrains }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Réservations totales</h3>
            <div class="stat-number">{{ $totalBookings }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Revenus</h3>
            <div class="stat-number">{{ number_format($totalRevenue, 2) }} DH</div>
        </div>
        
        <div class="stat-card">
            <h3>Confirmées</h3>
            <div class="stat-number" style="color: #27ae60;">{{ $confirmedBookings }}</div>
        </div>
        
        <div class="stat-card">
            <h3>En attente</h3>
            <div class="stat-number" style="color: #f39c12;">{{ $pendingBookings }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Annulées</h3>
            <div class="stat-number" style="color: #e74c3c;">{{ $cancelledBookings }}</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Upcoming Bookings -->
        <div class="table-container">
            <h2 style="margin-bottom: 20px;">Réservations à venir</h2>
            @if($upcomingBookings->isEmpty())
                <p style="text-align: center; color: #666; padding: 30px;">Aucune réservation à venir</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Terrain</th>
                            <th>Date</th>
                            <th>Horaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingBookings as $booking)
                            <tr>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->terrain->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</td>
                                <td>{{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="margin-top: 15px;">
                    <a href="{{ route('owner.bookings.index') }}" style="color: #27ae60;">Voir toutes les réservations →</a>
                </div>
            @endif
        </div>

        <!-- My Terrains -->
        <div class="table-container">
            <h2 style="margin-bottom: 20px;">Mes terrains</h2>
            @if($terrains->isEmpty())
                <p style="text-align: center; color: #666; padding: 30px;">Vous n'avez pas encore de terrains</p>
                <div style="text-align: center;">
                    <a href="{{ route('owner.terrains.create') }}" class="btn btn-primary">+ Ajouter un terrain</a>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Sport</th>
                            <th>Ville</th>
                            <th>Prix</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($terrains as $terrain)
                            <tr>
                                <td>{{ $terrain->name }}</td>
                                <td>{{ $terrain->sport->name }}</td>
                                <td>{{ $terrain->city }}</td>
                                <td>{{ number_format($terrain->price_per_hour, 2) }} DH</td>
                                <td>
                                    <a href="{{ route('owner.terrains.edit', $terrain->id_terrain) }}" class="btn btn-warning" style="padding: 3px 8px;">Modifier</a>
                                    <a href="{{ route('owner.terrains.time-slots', $terrain->id_terrain) }}" class="btn btn-secondary" style="padding: 3px 8px;">Créneaux</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="margin-top: 15px;">
                    <a href="{{ route('owner.terrains.create') }}" class="btn btn-primary">+ Ajouter un terrain</a>
                </div>
            @endif
        </div>
    </div>
@endsection