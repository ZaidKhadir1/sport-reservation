@extends('admin.layouts.admin')

@section('title', 'Dashboard - Admin')
@section('page-title', 'Tableau de bord')

@section('content')
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Utilisateurs</h3>
            <div class="stat-number">{{ $totalUsers }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Terrains</h3>
            <div class="stat-number">{{ $totalTerrains }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Réservations</h3>
            <div class="stat-number">{{ $totalReservations }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Sports</h3>
            <div class="stat-number">{{ $totalSports }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Avis</h3>
            <div class="stat-number">{{ $totalReviews }}</div>
        </div>
        
        <div class="stat-card">
            <h3>Revenus</h3>
            <div class="stat-number">{{ number_format($totalRevenue, 2) }} DH</div>
        </div>
    </div>

    <!-- Booking Status Stats -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="border-top: 5px solid #27ae60;">
            <h3>Confirmées</h3>
            <div class="stat-number" style="color: #27ae60;">{{ $confirmedBookings }}</div>
        </div>
        
        <div class="stat-card" style="border-top: 5px solid #f39c12;">
            <h3>En attente</h3>
            <div class="stat-number" style="color: #f39c12;">{{ $pendingBookings }}</div>
        </div>
        
        <div class="stat-card" style="border-top: 5px solid #e74c3c;">
            <h3>Annulées</h3>
            <div class="stat-number" style="color: #e74c3c;">{{ $cancelledBookings }}</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Recent Users -->
        <div class="table-container">
            <h2 style="margin-bottom: 20px;">Utilisateurs récents</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge badge-{{ $user->role }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 15px;">
                <a href="{{ route('admin.users.index') }}" style="color: #3498db;">Voir tous les utilisateurs →</a>
            </div>
        </div>

        <!-- Recent Reservations -->
        <div class="table-container">
            <h2 style="margin-bottom: 20px;">Réservations récentes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Terrain</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentReservations as $reservation)
                        <tr>
                            <td>{{ $reservation->user->name }}</td>
                            <td>{{ $reservation->terrain->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</td>
                            <td>
                                @if($reservation->status == 'confirmed')
                                    <span style="color: #27ae60;">Confirmée</span>
                                @elseif($reservation->status == 'pending')
                                    <span style="color: #f39c12;">En attente</span>
                                @else
                                    <span style="color: #e74c3c;">Annulée</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 15px;">
                <a href="{{ route('admin.reservations.index') }}" style="color: #3498db;">Voir toutes les réservations →</a>
            </div>
        </div>
    </div>

    <!-- Today's Bookings -->
    @if($todayBookings->isNotEmpty())
        <div class="table-container" style="margin-top: 30px;">
            <h2 style="margin-bottom: 20px;">Réservations du jour ({{ \Carbon\Carbon::today()->format('d/m/Y') }})</h2>
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Terrain</th>
                        <th>Horaire</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todayBookings as $booking)
                        <tr>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->terrain->name }}</td>
                            <td>{{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}</td>
                            <td>
                                @if($booking->status == 'confirmed')
                                    <span style="color: #27ae60;">Confirmée</span>
                                @elseif($booking->status == 'pending')
                                    <span style="color: #f39c12;">En attente</span>
                                @else
                                    <span style="color: #e74c3c;">Annulée</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection