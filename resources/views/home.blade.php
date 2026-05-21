@extends('layouts.app')

@section('title', 'Accueil - SportReserve')

@push('styles')
<style>
    /* ═══════════════════════
       HERO
    ═══════════════════════ */
    .hero {
        background: var(--navy);
        border-radius: var(--radius-2xl);
        padding: 72px 48px 60px;
        margin-bottom: 48px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 50% at 15% 60%, rgba(0,102,255,0.18) 0%, transparent 70%),
            radial-gradient(ellipse 50% 40% at 85% 30%, rgba(0,102,255,0.12) 0%, transparent 60%);
        pointer-events: none;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(0,102,255,0.18);
        border: 1px solid rgba(0,102,255,0.35);
        border-radius: 20px;
        padding: 5px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #93c5fd;
        margin-bottom: 24px;
        position: relative;
        z-index: 1;
    }

    .hero-dot {
        width: 7px; height: 7px;
        background: var(--blue);
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 3px rgba(0,102,255,0.3);
    }

    .hero h1 {
        font-size: 2.9rem;
        font-weight: 700;
        letter-spacing: -0.04em;
        line-height: 1.15;
        margin-bottom: 16px;
        color: #fff;
        position: relative;
        z-index: 1;
        max-width: 660px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero p {
        font-size: 16px;
        color: var(--navy-200);
        max-width: 500px;
        margin: 0 auto 32px;
        line-height: 1.7;
        position: relative;
        z-index: 1;
    }

    /* Hero search bar */
    .hero-search {
        background: var(--white);
        border-radius: var(--radius-lg);
        display: flex;
        align-items: stretch;
        overflow: hidden;
        max-width: 760px;
        margin: 0 auto 32px;
        position: relative;
        z-index: 1;
        box-shadow: 0 8px 32px rgba(0,0,0,0.28);
    }

    .hero-search-field {
        flex: 1;
        padding: 13px 18px;
        border-right: 1px solid var(--gray-200);
        text-align: left;
    }

    .hero-search-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: var(--gray-400);
        display: block;
        margin-bottom: 3px;
    }

    .hero-search-field input,
    .hero-search-field select {
        width: 100%;
        border: none;
        outline: none;
        font-size: 14px;
        color: var(--gray-900);
        font-family: inherit;
        background: transparent;
    }

    .hero-search-field input::placeholder { color: var(--gray-400); }

    .hero-search-btn {
        background: var(--blue);
        color: #fff;
        border: none;
        padding: 0 28px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
        white-space: nowrap;
        text-decoration: none;
    }

    .hero-search-btn:hover { background: var(--blue-dark); }

    /* Hero bottom actions */
    .hero-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .btn-hero-primary {
        background: var(--blue);
        color: #fff;
        padding: 12px 28px;
        border-radius: var(--radius-md);
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: var(--shadow-blue);
    }

    .btn-hero-primary:hover { background: var(--blue-dark); transform: translateY(-1px); }

    .btn-hero-secondary {
        background: transparent;
        color: var(--navy-200);
        padding: 12px 28px;
        border-radius: var(--radius-md);
        font-weight: 500;
        font-size: 15px;
        text-decoration: none;
        border: 1.5px solid rgba(255,255,255,0.18);
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-hero-secondary:hover { border-color: rgba(255,255,255,0.45); color: #fff; }

    /* ═══════════════════════
       STATS BAR
    ═══════════════════════ */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        overflow: hidden;
        margin-bottom: 52px;
        box-shadow: var(--shadow-sm);
    }

    .stat-item {
        padding: 28px 20px;
        text-align: center;
        border-right: 1px solid var(--gray-200);
        transition: background 0.15s;
    }

    .stat-item:last-child { border-right: none; }
    .stat-item:hover { background: var(--blue-light); }

    .stat-number {
        font-size: 2.1rem;
        font-weight: 700;
        color: var(--blue);
        letter-spacing: -0.04em;
        line-height: 1;
        margin-bottom: 6px;
    }

    .stat-label {
        font-size: 13px;
        color: var(--gray-500);
        font-weight: 500;
    }

    /* ═══════════════════════
       FEATURES
    ═══════════════════════ */
    .features-section { margin-bottom: 52px; }

    .section-header-block { margin-bottom: 28px; }

    .section-header-block h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--gray-900);
        letter-spacing: -0.03em;
        margin-bottom: 6px;
    }

    .section-header-block p {
        font-size: 15px;
        color: var(--gray-500);
        max-width: 480px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 16px;
    }

    .feature-card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 28px 24px;
        transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
    }

    .feature-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        border-color: var(--blue-mid);
    }

    .feature-icon {
        width: 46px; height: 46px;
        background: var(--blue-light);
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 16px;
    }

    .feature-icon svg { width: 22px; height: 22px; }

    .feature-card h3 { font-size: 15px; font-weight: 700; color: var(--gray-900); margin-bottom: 8px; }
    .feature-card p  { font-size: 13px; color: var(--gray-500); line-height: 1.65; }

    /* ═══════════════════════
       TERRAIN CARDS
    ═══════════════════════ */
    .terrains-section { margin-bottom: 52px; }

    .terrain-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .terrain-card {
        background: var(--white);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
    }

    .terrain-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-3px); }

    .terrain-image { width: 100%; height: 190px; object-fit: cover; display: block; }

    .terrain-image-placeholder {
        width: 100%; height: 190px;
        background: var(--navy);
        display: flex; align-items: center; justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .terrain-image-placeholder::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 60%, rgba(0,102,255,0.2) 0%, transparent 60%);
    }

    .terrain-image-placeholder i { font-size: 52px; color: rgba(255,255,255,0.12); }

    .terrain-info { padding: 16px 20px; }

    .terrain-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }

    .terrain-tag { font-size: 11px; font-weight: 600; background: var(--blue-light); color: var(--blue-text); padding: 3px 9px; border-radius: 20px; }

    .terrain-location {
        font-size: 12px; color: var(--gray-400);
        display: flex; align-items: center; gap: 4px;
    }

    .terrain-info h3 { font-size: 15px; font-weight: 700; color: var(--gray-900); margin-bottom: 12px; letter-spacing: -0.01em; }

    .terrain-rating { display: flex; align-items: center; gap: 4px; margin-bottom: 12px; }
    .terrain-stars  { color: #f59e0b; font-size: 12px; letter-spacing: 1px; }
    .terrain-rating-num   { font-size: 13px; font-weight: 700; color: var(--gray-900); }
    .terrain-rating-count { font-size: 12px; color: var(--gray-400); }

    .terrain-footer { display: flex; align-items: center; justify-content: space-between; padding-top: 12px; border-top: 1px solid var(--gray-100); }

    .terrain-price      { font-size: 16px; font-weight: 700; color: var(--gray-900); }
    .terrain-price span { font-size: 12px; font-weight: 400; color: var(--gray-400); }

    .btn-reserve {
        background: var(--blue); color: #fff;
        padding: 8px 18px; border-radius: var(--radius-md);
        font-size: 13px; font-weight: 600;
        text-decoration: none; transition: background 0.15s;
        box-shadow: var(--shadow-blue);
    }

    .btn-reserve:hover { background: var(--blue-dark); }

    /* ═══════════════════════
       SKELETON LOADERS
    ═══════════════════════ */
    @keyframes shimmer {
        0%   { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    .skeleton {
        background: linear-gradient(90deg, var(--gray-100) 25%, var(--gray-200) 50%, var(--gray-100) 75%);
        background-size: 200% 100%;
        animation: shimmer 1.4s infinite;
        border-radius: var(--radius-md);
    }

    .skeleton-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-xl); overflow: hidden; }
    .skeleton-img  { height: 190px; width: 100%; border-radius: 0; }
    .skeleton-body { padding: 16px 20px; }
    .skeleton-line { height: 12px; margin-bottom: 10px; }

    /* ═══════════════════════
       CTA BANNER
    ═══════════════════════ */
    .cta-banner {
        background: var(--blue);
        border-radius: var(--radius-2xl);
        padding: 52px 40px;
        text-align: center;
        margin-bottom: 52px;
        position: relative;
        overflow: hidden;
    }

    .cta-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 50% 80% at 90% 50%, rgba(255,255,255,0.08) 0%, transparent 60%),
            radial-gradient(ellipse 40% 60% at 10% 40%, rgba(255,255,255,0.06) 0%, transparent 50%);
        pointer-events: none;
    }

    .cta-banner h2 {
        font-size: 1.9rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: -0.03em;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }

    .cta-banner p {
        font-size: 15px;
        color: rgba(255,255,255,0.75);
        margin-bottom: 28px;
        position: relative;
        z-index: 1;
    }

    .btn-cta {
        background: #fff;
        color: var(--blue);
        padding: 13px 32px;
        border-radius: var(--radius-md);
        font-weight: 700;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 1;
    }

    .btn-cta:hover { background: #f0f7ff; transform: translateY(-1px); }

    /* ═══════════════════════
       RESPONSIVE
    ═══════════════════════ */
    @media (max-width: 768px) {
        .hero { padding: 48px 24px 40px; }
        .hero h1 { font-size: 2rem; }

        .hero-search { flex-direction: column; }
        .hero-search-field { border-right: none; border-bottom: 1px solid var(--gray-200); }
        .hero-search-btn   { padding: 14px; justify-content: center; }

        .stats-bar { grid-template-columns: 1fr 1fr; }
        .stat-item:nth-child(2) { border-right: none; }
        .stat-item:nth-child(1),
        .stat-item:nth-child(2) { border-bottom: 1px solid var(--gray-200); }

        .cta-banner { padding: 40px 24px; }
    }

    @media (max-width: 480px) {
        .stats-bar { grid-template-columns: 1fr; }
        .stat-item { border-right: none; border-bottom: 1px solid var(--gray-200); }
        .stat-item:last-child { border-bottom: none; }
    }
</style>
@endpush

@section('content')

    {{-- ─── HERO ─── --}}
    <div class="hero">
        <div class="hero-eyebrow">
            <span class="hero-dot"></span>
            Plus de 200 terrains disponibles au Maroc
        </div>

        <h1>Réservez votre terrain de sport en quelques clics</h1>
        <p>Trouvez et réservez facilement des terrains de football, basketball, tennis et plus encore dans votre région.</p>

        <div class="hero-search">
            <div class="hero-search-field">
                <span class="hero-search-label">Sport</span>
                <input type="text" placeholder="Football, Tennis, Basketball…" id="searchSport">
            </div>
            <div class="hero-search-field">
                <span class="hero-search-label">Ville</span>
                <input type="text" placeholder="Casablanca, Rabat…" id="searchCity">
            </div>
            <div class="hero-search-field">
                <span class="hero-search-label">Date</span>
                <input type="date" id="searchDate">
            </div>
            <a href="{{ route('terrains.index') }}" class="hero-search-btn" id="heroSearchBtn">
                <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                    <circle cx="7" cy="7" r="5" stroke="white" stroke-width="1.8"/>
                    <path d="M11 11L14 14" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                Rechercher
            </a>
        </div>

        <div class="hero-actions">
            <a href="{{ route('terrains.index') }}" class="btn-hero-primary">Explorer tous les terrains</a>
            @guest
            <a href="{{ route('register') }}" class="btn-hero-secondary">Créer un compte gratuitement</a>
            @endguest
        </div>
    </div>

    {{-- ─── STATS ─── --}}
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-number" id="sportsCount">—</div>
            <div class="stat-label">Sports disponibles</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" id="terrainsCount">—</div>
            <div class="stat-label">Terrains</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" id="usersCount">—</div>
            <div class="stat-label">Utilisateurs actifs</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" id="bookingsCount">—</div>
            <div class="stat-label">Réservations effectuées</div>
        </div>
    </div>

    {{-- ─── FEATURES ─── --}}
    <div class="features-section">
        <div class="section-header-block">
            <p class="section-eyebrow">Pourquoi SportReserve</p>
            <h2>La façon la plus simple de réserver</h2>
            <p>Tout ce dont vous avez besoin pour jouer, en un seul endroit.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 22 22" fill="none">
                        <rect x="3" y="4" width="16" height="15" rx="2" stroke="var(--blue)" stroke-width="1.6"/>
                        <path d="M3 9h16" stroke="var(--blue)" stroke-width="1.6"/>
                        <path d="M8 2v4M14 2v4" stroke="var(--blue)" stroke-width="1.6" stroke-linecap="round"/>
                        <path d="M7 13h8" stroke="var(--blue)" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3>Réservation en quelques clics</h3>
                <p>Choisissez votre terrain, sélectionnez une date et un créneau en moins de 2 minutes.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 22 22" fill="none">
                        <rect x="2" y="5" width="18" height="13" rx="2" stroke="var(--blue)" stroke-width="1.6"/>
                        <path d="M2 10h18" stroke="var(--blue)" stroke-width="1.6"/>
                        <path d="M6 14h5" stroke="var(--blue)" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3>Paiement sécurisé</h3>
                <p>Paiement en ligne sécurisé via Stripe ou PayPal. Vos données sont toujours protégées.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 22 22" fill="none">
                        <path d="M11 2l2.5 5.5H19l-4.5 3.5 1.7 5.5L11 13.4l-5.2 3.1 1.7-5.5L3 7.5h5.5z" stroke="var(--blue)" stroke-width="1.6" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Avis vérifiés</h3>
                <p>Consultez les avis authentiques des autres joueurs avant de réserver votre terrain.</p>
            </div>
        </div>
    </div>

    {{-- ─── POPULAR TERRAINS ─── --}}
    <div class="terrains-section">
        <div class="section-header">
            <div>
                <p class="section-eyebrow">Les plus réservés</p>
                <span class="section-title">Terrains populaires</span>
            </div>
            <a href="{{ route('terrains.index') }}" class="btn btn-outline">Voir tous →</a>
        </div>

        <div class="terrain-grid" id="terrainsGrid">
            @for($i = 0; $i < 3; $i++)
            <div class="skeleton-card">
                <div class="skeleton skeleton-img"></div>
                <div class="skeleton-body">
                    <div class="skeleton skeleton-line" style="width:50%"></div>
                    <div class="skeleton skeleton-line" style="width:75%"></div>
                    <div class="skeleton skeleton-line" style="width:38%"></div>
                </div>
            </div>
            @endfor
        </div>
    </div>

    {{-- ─── CTA BANNER ─── --}}
    @guest
    <div class="cta-banner">
        <h2>Prêt à jouer ?</h2>
        <p>Créez votre compte gratuitement et réservez votre premier terrain en moins de 2 minutes.</p>
        <a href="{{ route('register') }}" class="btn-cta">Commencer gratuitement →</a>
    </div>
    @endguest

@endsection

@push('scripts')
<script>
    // Hero search redirect
    document.getElementById('heroSearchBtn').addEventListener('click', function(e) {
        const sport = document.getElementById('searchSport').value;
        const city  = document.getElementById('searchCity').value;
        const date  = document.getElementById('searchDate').value;
        const params = new URLSearchParams();
        if (sport) params.set('sport', sport);
        if (city)  params.set('city', city);
        if (date)  params.set('date', date);
        const qs = params.toString();
        if (qs) {
            e.preventDefault();
            window.location.href = '{{ route("terrains.index") }}' + '?' + qs;
        }
    });

    // Charger les statistiques
    fetch('/api/stats')
        .then(response => response.json())
        .then(data => {
            document.getElementById('sportsCount').innerText  = data.sports;
            document.getElementById('terrainsCount').innerText = data.terrains;
            document.getElementById('usersCount').innerText   = data.users;
            document.getElementById('bookingsCount').innerText = data.bookings;
        })
        .catch(() => {
            ['sportsCount','terrainsCount','usersCount','bookingsCount'].forEach(function(id) {
                document.getElementById(id).innerText = '—';
            });
        });

    // Charger les terrains populaires
    fetch('/api/popular-terrains')
        .then(response => response.json())
        .then(terrains => {
            const grid = document.getElementById('terrainsGrid');
            grid.innerHTML = '';

            if (!terrains.length) {
                grid.innerHTML = '<p style="color:var(--gray-400);font-size:14px;">Aucun terrain disponible pour le moment.</p>';
                return;
            }

            terrains.forEach(terrain => {
                const card = document.createElement('div');
                card.className = 'terrain-card';
                card.innerHTML = `
                    ${terrain.image
                        ? `<img src="/storage/${terrain.image}" class="terrain-image" alt="${terrain.name}">`
                        : `<div class="terrain-image-placeholder"><i class="fas fa-futbol"></i></div>`
                    }
                    <div class="terrain-info">
                        <div class="terrain-meta">
                            <span class="terrain-tag">${terrain.sport_name}</span>
                            <span class="terrain-location">
                                <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                                    <path d="M6 1C4.3 1 3 2.3 3 4c0 2.5 3 7 3 7s3-4.5 3-7c0-1.7-1.3-3-3-3z" stroke="#94a3b8" stroke-width="1.2"/>
                                    <circle cx="6" cy="4" r="1" fill="#94a3b8"/>
                                </svg>
                                ${terrain.city}
                            </span>
                        </div>
                        <h3>${terrain.name}</h3>
                        <div class="terrain-footer">
                            <div class="terrain-price">
                                ${parseFloat(terrain.price_per_hour).toFixed(0)} DH
                                <span>/ heure</span>
                            </div>
                            <a href="/terrains/${terrain.id_terrain}" class="btn-reserve">Réserver</a>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        })
        .catch(() => {
            document.getElementById('terrainsGrid').innerHTML =
                '<p style="color:var(--gray-400);font-size:14px;">Impossible de charger les terrains.</p>';
        });
</script>
@endpush