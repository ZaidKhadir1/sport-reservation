@extends('layouts.app')

@section('title', 'Accueil - SportReserve')

@section('content')
    <!-- Hero Section -->
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 style="font-size: 3rem; color: #333; margin-bottom: 20px;">
            Réservez votre terrain de sport
        </h1>
        <p style="font-size: 1.2rem; color: #666; max-width: 600px; margin: 0 auto;">
            Trouvez et réservez facilement des terrains de football, basketball, tennis et plus encore dans votre région
        </p>
    </div>

    <!-- Quick Links -->
    <div style="text-align: center; margin: 50px 0;">
        <a href="/terrains" class="btn btn-primary" style="font-size: 1.2rem; padding: 15px 40px;">
            Voir tous les terrains
        </a>
    </div>

    <!-- Sample Stats -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px;">
        @php
            use App\Models\Terrain;
            use App\Models\User;
            use App\Models\Reservation;
            
            $totalTerrains = Terrain::count();
            $totalUsers = User::count();
            $totalReservations = Reservation::count();
        @endphp
        
        <div class="card" style="text-align: center;">
            <h2 style="font-size: 2.5rem; color: #667eea;">{{ $totalTerrains }}</h2>
            <p>Terrains disponibles</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <h2 style="font-size: 2.5rem; color: #667eea;">{{ $totalUsers }}</h2>
            <p>Utilisateurs inscrits</p>
        </div>
        
        <div class="card" style="text-align: center;">
            <h2 style="font-size: 2.5rem; color: #667eea;">{{ $totalReservations }}</h2>
            <p>Réservations effectuées</p>
        </div>
    </div>
@endsection