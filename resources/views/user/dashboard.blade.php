@extends('layouts.app')

@section('title', 'Tableau de bord - SportReserve')

@section('content')
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 2.5rem;">Tableau de bord</h1>
        <p style="color: #666;">Bienvenue, {{ $user->name }} !</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;">
        <div class="card" style="text-align: center; padding: 25px;">
            <h2 style="font-size: 2.5rem; color: #667eea;">{{ $totalBookings }}</h2>
            <p style="color: #666;">Réservations totales</p>
        </div>
        
        <div class="card" style="text-align: center; padding: 25px;">
            <h2 style="font-size: 2.5rem; color: #28a745;">{{ $upcomingBookings }}</h2>
            <p style="color: #666;">Réservations à venir</p>
        </div>
        
        <div class="card" style="text-align: center; padding: 25px;">
            <h2 style="font-size: 2.5rem; color: #ffc107;">{{ $totalReviews }}</h2>
            <p style="color: #666;">Avis publiés</p>
        </div>
        
        <div class="card" style="text-align: center; padding: 25px;">
            <h2 style="font-size: 2.5rem; color: #17a2b8;">{{ $user->created_at->diffForHumans() }}</h2>
            <p style="color: #666;">Membre depuis</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Left Column -->
        <div>
            <!-- Next Booking -->
            @if($nextBooking)
                <div class="card" style="margin-bottom: 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div style="padding: 20px;">
                        <h3 style="color: white; margin-bottom: 15px;">Prochaine réservation</h3>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <h4 style="color: white; font-size: 1.3rem;">{{ $nextBooking->terrain->name }}</h4>
                                <p style="color: rgba(255,255,255,0.9); margin: 5px 0;">
                                    {{ \Carbon\Carbon::parse($nextBooking->date)->format('d/m/Y') }} • 
                                    {{ substr($nextBooking->timeSlot->start_time, 0, 5) }} - {{ substr($nextBooking->timeSlot->end_time, 0, 5) }}
                                </p>
                                <p style="color: rgba(255,255,255,0.9);">
                                    {{ $nextBooking->terrain->city }}
                                </p>
                            </div>
                            <a href="{{ route('reservations.show', $nextBooking->id_reservation) }}" 
                               class="btn" style="background: white; color: #667eea;">Voir détails</a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Recent Bookings -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>Réservations récentes</h3>
                    <a href="{{ route('user.booking-history') }}" class="btn btn-secondary">Voir tout</a>
                </div>
                
                @if($recentBookings->isEmpty())
                    <p style="color: #666; text-align: center; padding: 30px;">
                        Vous n'avez pas encore de réservations.
                        <br>
                        <a href="{{ route('terrains.index') }}" style="color: #667eea;">Parcourir les terrains</a>
                    </p>
                @else
                    @foreach($recentBookings as $booking)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #eee;">
                            <div>
                                <strong>{{ $booking->terrain->name }}</strong>
                                <p style="margin: 5px 0 0 0; color: #666; font-size: 0.9rem;">
                                    {{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }} • 
                                    {{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}
                                </p>
                            </div>
                            <div>
                                @if($booking->status == 'confirmed')
                                    <span style="color: #28a745;">✓ Confirmée</span>
                                @elseif($booking->status == 'cancelled')
                                    <span style="color: #dc3545;">✗ Annulée</span>
                                @else
                                    <span style="color: #ffc107;">⏳ En attente</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Right Column - Profile Menu -->
        <div>
            <div class="card">
                <h3 style="margin-bottom: 20px;">Mon profil</h3>
                
                <div style="margin-bottom: 20px;">
                    <p><strong>Nom:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Téléphone:</strong> {{ $user->phone ?? 'Non renseigné' }}</p>
                </div>

                <div style="display: grid; gap: 10px;">
                    <a href="{{ route('user.edit-profile') }}" class="btn btn-primary" style="text-align: center; text-decoration: none;">
                        Modifier le profil
                    </a>
                    <a href="{{ route('user.change-password') }}" class="btn btn-secondary" style="text-align: center; text-decoration: none;">
                        Changer le mot de passe
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card" style="margin-top: 20px;">
                <h3 style="margin-bottom: 15px;">Liens rapides</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px;">
                        <a href="{{ route('terrains.index') }}" style="color: #667eea; text-decoration: none;">
                            <i class="fas fa-search"></i>  Rechercher un terrain
                        </a>
                    </li>
                    <li style="margin-bottom: 10px;">
                        <a href="{{ route('reservations.my') }}" style="color: #667eea; text-decoration: none;">
                            <i class="fas fa-calendar-check"></i> Mes réservations
                        </a>
                    </li>
                    <li style="margin-bottom: 10px;">
                        <a href="{{ route('user.booking-history') }}" style="color: #667eea; text-decoration: none;">
                            <i class="fas fa-book"></i> Historique complet
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection