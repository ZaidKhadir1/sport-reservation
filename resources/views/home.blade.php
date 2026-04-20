@extends('layouts.app')

@section('title', 'Accueil - SportReserve')

@push('styles')
<style>
    /* Hero Section avec background professionnel */
    .hero {
        position: relative;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        background-size: 200% 200%;
        animation: gradientShift 10s ease infinite;
        border-radius: 20px;
        padding: 80px 40px;
        margin-bottom: 60px;
        text-align: center;
        color: white;
        overflow: hidden;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Motif de fond subtil */
    .hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 1200'%3E%3Cpath fill='rgba(255,255,255,0.03)' d='M0,0 L1200,1200 M1200,0 L0,1200' stroke-width='2'/%3E%3C/svg%3E");
        background-repeat: repeat;
        pointer-events: none;
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto 30px;
        position: relative;
        z-index: 1;
    }

    .hero .btn-hero {
        background: white;
        color: #667eea;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        position: relative;
        z-index: 1;
    }

    .hero .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    /* Section des fonctionnalités */
    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 30px rgba(0,0,0,0.1);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .feature-icon i {
        font-size: 30px;
        color: white;
    }

    .feature-card h3 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: #333;
    }

    .feature-card p {
        color: #666;
        line-height: 1.6;
    }

    /* Section des statistiques */
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
        background: white;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 60px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        text-align: center;
    }

    .stat-item h2 {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 5px;
    }

    .stat-item p {
        color: #666;
        font-weight: 500;
    }

    /* Terrains populaires */
    .section-title {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-title h2 {
        font-size: 2rem;
        color: #333;
        margin-bottom: 10px;
    }

    .section-title p {
        color: #666;
        max-width: 600px;
        margin: 0 auto;
    }

    .terrain-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .terrain-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .terrain-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .terrain-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .terrain-image-placeholder {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .terrain-image-placeholder i {
        font-size: 60px;
        color: white;
        opacity: 0.5;
    }

    .terrain-info {
        padding: 20px;
    }

    .terrain-info h3 {
        margin-bottom: 10px;
        font-size: 1.2rem;
    }

    .terrain-info p {
        color: #666;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .terrain-price {
        font-size: 1.1rem;
        font-weight: bold;
        color: #28a745;
        margin: 10px 0;
    }

    .btn-outline {
        display: inline-block;
        padding: 10px 20px;
        border: 2px solid #667eea;
        border-radius: 30px;
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        width: 100%;
        text-align: center;
    }

    .btn-outline:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero {
            padding: 50px 20px;
        }

        .hero h1 {
            font-size: 2rem;
        }

        .stats {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
@endpush

@section('content')
    <!-- Hero Section avec background animé -->
    <div class="hero">
        <h1>Réservez votre terrain de sport</h1>
        <p>Trouvez et réservez facilement des terrains de football, basketball, tennis et plus encore dans votre région</p>
        <a href="{{ route('terrains.index') }}" class="btn-hero">
            <i class="fas fa-search"></i> Explorer les terrains
        </a>
    </div>

    <!-- Fonctionnalités -->
    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Réservation facile</h3>
            <p>Choisissez votre terrain, sélectionnez une date et un créneau en quelques clics</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-credit-card"></i>
            </div>
            <h3>Paiement sécurisé</h3>
            <p>Paiement en ligne sécurisé via Stripe ou PayPal</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-star"></i>
            </div>
            <h3>Avis vérifiés</h3>
            <p>Consultez les avis des autres joueurs avant de réserver</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats">
        <div class="stat-item">
            <h2 id="sportsCount">0</h2>
            <p><i class="fas fa-medal"></i> Sports disponibles</p>
        </div>
        <div class="stat-item">
            <h2 id="terrainsCount">0</h2>
            <p><i class="fas fa-map-marker-alt"></i> Terrains</p>
        </div>
        <div class="stat-item">
            <h2 id="usersCount">0</h2>
            <p><i class="fas fa-users"></i> Utilisateurs actifs</p>
        </div>
        <div class="stat-item">
            <h2 id="bookingsCount">0</h2>
            <p><i class="fas fa-calendar-alt"></i> Réservations</p>
        </div>
    </div>

    <!-- Terrains populaires -->
    <div class="section-title">
        <h2>🏆 Terrains populaires</h2>
        <p>Découvrez les terrains les plus réservés par notre communauté</p>
    </div>

    <div class="terrain-grid" id="terrainsGrid">
        <!-- Les terrains seront chargés dynamiquement -->
    </div>
@endsection

@push('scripts')
<script>
    // Charger les statistiques
    fetch('/api/stats')
        .then(response => response.json())
        .then(data => {
            document.getElementById('sportsCount').innerText = data.sports;
            document.getElementById('terrainsCount').innerText = data.terrains;
            document.getElementById('usersCount').innerText = data.users;
            document.getElementById('bookingsCount').innerText = data.bookings;
        });

    // Charger les terrains populaires
    fetch('/api/popular-terrains')
        .then(response => response.json())
        .then(terrains => {
            const grid = document.getElementById('terrainsGrid');
            grid.innerHTML = '';
            terrains.forEach(terrain => {
                const card = document.createElement('div');
                card.className = 'terrain-card';
                card.innerHTML = `
                    ${terrain.image ? 
                        `<img src="/storage/${terrain.image}" class="terrain-image" alt="${terrain.name}">` : 
                        `<div class="terrain-image-placeholder"><i class="fas fa-futbol"></i></div>`
                    }
                    <div class="terrain-info">
                        <h3>${terrain.name}</h3>
                        <p><i class="fas fa-map-marker-alt"></i> ${terrain.city}</p>
                        <p><i class="fas fa-tag"></i> ${terrain.sport_name}</p>
                        <div class="terrain-price"><i class="fas fa-dollar-sign"></i> ${parseFloat(terrain.price_per_hour).toFixed(2)} DH/heure</div>
                        <a href="/terrains/${terrain.id_terrain}" class="btn-outline">Voir disponibilités</a>
                    </div>
                `;
                grid.appendChild(card);
            });
        });
</script>
@endpush