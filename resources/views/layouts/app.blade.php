<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sport Reservation') - Réservez votre terrain</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* ── Brand Blue (accent / CTA) ── */
            --blue:          #0066FF;
            --blue-dark:     #0052cc;
            --blue-light:    #e8f0fe;
            --blue-mid:      #c7d7f8;
            --blue-text:     #003d99;

            /* ── Navy (header / footer) ── */
            --navy:          #0f172a;
            --navy-800:      #1e293b;
            --navy-600:      #334155;
            --navy-400:      #64748b;
            --navy-200:      #cbd5e1;
            --navy-100:      #e2e8f0;

            /* ── Page interior neutrals ── */
            --white:         #ffffff;
            --surface:       #f6f8fc;
            --gray-100:      #f1f5f9;
            --gray-200:      #e2e8f0;
            --gray-300:      #cbd5e1;
            --gray-400:      #94a3b8;
            --gray-500:      #64748b;
            --gray-600:      #475569;
            --gray-700:      #334155;
            --gray-900:      #0f172a;

            /* ── Status ── */
            --green:         #059669;
            --green-light:   #d1fae5;
            --green-text:    #065f46;
            --green-border:  #6ee7b7;
            --red-light:     #fee2e2;
            --red-text:      #991b1b;
            --red-border:    #fca5a5;
            --amber:         #d97706;
            --amber-light:   #fef3c7;

            /* ── Radii ── */
            --radius-sm:  6px;
            --radius-md:  8px;
            --radius-lg:  12px;
            --radius-xl:  16px;
            --radius-2xl: 20px;

            /* ── Shadows ── */
            --shadow-sm:   0 1px 3px rgba(15,23,42,0.06), 0 1px 2px rgba(15,23,42,0.04);
            --shadow-md:   0 4px 12px rgba(15,23,42,0.08), 0 2px 6px rgba(15,23,42,0.04);
            --shadow-lg:   0 10px 28px rgba(15,23,42,0.12), 0 4px 10px rgba(15,23,42,0.06);
            --shadow-blue: 0 4px 14px rgba(0,102,255,0.22);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            color: var(--gray-900);
            background-color: var(--surface);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a { text-decoration: none; color: inherit; }

        /* ═══════════════════════
           TOP UTILITY BAR
        ═══════════════════════ */
        .topbar { background: var(--navy); }

        .topbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 7px 24px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 18px;
        }

        .topbar a {
            color: var(--navy-200);
            font-size: 12px;
            font-weight: 500;
            transition: color 0.15s;
        }

        .topbar a:hover { color: #fff; }
        .topbar-sep { width: 1px; height: 12px; background: var(--navy-600); }

        /* ═══════════════════════
           HEADER
        ═══════════════════════ */
        header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 66px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-left { display: flex; align-items: center; gap: 32px; }

        .logo { display: flex; align-items: center; gap: 9px; text-decoration: none; flex-shrink: 0; }

        .logo-icon {
            width: 34px; height: 34px;
            background: var(--blue);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }

        .logo-text { font-size: 18px; font-weight: 700; color: var(--gray-900); letter-spacing: -0.03em; }

        .main-nav { display: flex; align-items: center; gap: 2px; }

        .main-nav a {
            color: var(--gray-600);
            font-size: 14px;
            font-weight: 500;
            padding: 7px 14px;
            border-radius: var(--radius-md);
            transition: background 0.15s, color 0.15s;
        }

        .main-nav a:hover,
        .main-nav a.active { background: var(--blue-light); color: var(--blue); }

        .header-right { display: flex; align-items: center; gap: 8px; }

        .nav-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: var(--blue-light); color: var(--blue-text);
            font-size: 13px; font-weight: 600;
            padding: 6px 14px; border-radius: 20px;
            border: 1px solid var(--blue-mid);
            transition: background 0.15s;
        }

        .nav-badge:hover { background: #d6e4ff; }

        .user-menu {
            display: flex; align-items: center; gap: 8px;
            padding: 5px 12px 5px 8px;
            border: 1.5px solid var(--gray-200);
            border-radius: 24px; cursor: pointer;
            transition: box-shadow 0.15s, border-color 0.15s;
        }

        .user-menu:hover { border-color: var(--gray-300); box-shadow: var(--shadow-md); }

        .user-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: var(--blue); color: #fff;
            font-size: 11px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }

        .user-name { font-size: 13px; font-weight: 600; color: var(--gray-700); }

        /* ═══════════════════════
           BUTTONS
        ═══════════════════════ */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            padding: 9px 20px; border-radius: var(--radius-md);
            font-size: 14px; font-weight: 600; cursor: pointer;
            transition: all 0.15s; border: none;
            font-family: inherit; text-decoration: none;
            white-space: nowrap; line-height: 1;
        }

        .btn-outline {
            background: var(--white); border: 1.5px solid var(--gray-300); color: var(--gray-700);
        }
        .btn-outline:hover { border-color: var(--gray-500); background: var(--gray-100); }

        .btn-primary { background: var(--blue); color: #fff; box-shadow: var(--shadow-blue); }
        .btn-primary:hover { background: var(--blue-dark); box-shadow: 0 6px 18px rgba(0,102,255,0.32); }

        .btn-dark    { background: var(--navy); color: #fff; }
        .btn-dark:hover { background: var(--navy-800); }

        .btn-success { background: var(--green); color: #fff; }
        .btn-success:hover { background: #047857; }

        .btn-danger  { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }

        .btn-ghost   { background: transparent; color: var(--blue); border: 1.5px solid var(--blue); }
        .btn-ghost:hover { background: var(--blue-light); }

        .btn-sm  { padding: 7px 14px; font-size: 13px; border-radius: var(--radius-sm); }
        .btn-lg  { padding: 13px 32px; font-size: 16px; border-radius: var(--radius-lg); }

        .btn-disabled, .btn:disabled {
            background: var(--gray-100); color: var(--gray-400);
            cursor: not-allowed; pointer-events: none;
            box-shadow: none; border-color: var(--gray-200);
        }

        /* ═══════════════════════
           MAIN
        ═══════════════════════ */
        main { flex: 1; max-width: 1200px; margin: 0 auto; width: 100%; padding: 36px 24px; }

        /* ═══════════════════════
           ALERTS
        ═══════════════════════ */
        .alert {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 18px; border-radius: var(--radius-lg);
            font-size: 14px; font-weight: 500; margin-bottom: 24px;
            animation: slideDown 0.3s ease;
        }

        .alert-success { background: var(--green-light); border: 1px solid var(--green-border); color: var(--green-text); }
        .alert-error   { background: var(--red-light);   border: 1px solid var(--red-border);   color: var(--red-text);   }

        .alert-icon  { width: 18px; height: 18px; flex-shrink: 0; }
        .alert-close { margin-left: auto; background: none; border: none; cursor: pointer; color: inherit; font-size: 18px; line-height: 1; opacity: .5; padding: 0; }
        .alert-close:hover { opacity: 1; }

        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to   { transform: translateY(0);     opacity: 1; }
        }

        /* ═══════════════════════
           CARDS
        ═══════════════════════ */
        .card { background: var(--white); border-radius: var(--radius-xl); border: 1px solid var(--gray-200); overflow: hidden; transition: box-shadow .2s, transform .2s; }
        .card:hover { box-shadow: var(--shadow-lg); transform: translateY(-3px); }
        .card-img { width: 100%; height: 185px; object-fit: cover; display: block; background: var(--gray-100); }
        .card-body { padding: 16px 20px; }
        .card-title { font-size: 15px; font-weight: 700; color: var(--gray-900); margin-bottom: 3px; }
        .card-subtitle { font-size: 13px; color: var(--gray-500); margin-bottom: 10px; }
        .card-footer { display: flex; align-items: center; justify-content: space-between; padding-top: 12px; border-top: 1px solid var(--gray-100); margin-top: 8px; }
        .card-price { font-size: 16px; font-weight: 700; color: var(--gray-900); }
        .card-price-unit { font-size: 12px; font-weight: 400; color: var(--gray-400); }

        /* ═══════════════════════
           BADGES & TAGS
        ═══════════════════════ */
        .badge { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 20px; }
        .badge-available { background: var(--green-light); color: var(--green-text); }
        .badge-full      { background: var(--red-light);   color: var(--red-text);   }
        .badge-info      { background: var(--blue-light);  color: var(--blue-text);  }
        .badge-pending   { background: var(--amber-light); color: var(--amber);      }

        .tag { display: inline-block; background: var(--gray-100); color: var(--gray-600); font-size: 12px; font-weight: 500; padding: 3px 10px; border-radius: 20px; }

        /* ═══════════════════════
           RATINGS
        ═══════════════════════ */
        .rating { display: flex; align-items: center; gap: 4px; margin-bottom: 8px; }
        .stars   { color: #f59e0b; font-size: 13px; letter-spacing: 1px; }
        .rating-score { font-size: 13px; font-weight: 700; color: var(--gray-900); }
        .rating-count { font-size: 12px; color: var(--gray-400); }

        /* ═══════════════════════
           GRID
        ═══════════════════════ */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }

        /* ═══════════════════════
           SEARCH BAR
        ═══════════════════════ */
        .search-bar { display: flex; align-items: stretch; background: var(--white); border: 2px solid var(--blue); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-blue); }
        .search-field { flex: 1; padding: 12px 18px; border-right: 1px solid var(--gray-200); }
        .search-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--gray-400); display: block; margin-bottom: 3px; }
        .search-field input, .search-field select { width: 100%; border: none; outline: none; font-size: 14px; color: var(--gray-900); background: transparent; font-family: inherit; }
        .search-field input::placeholder { color: var(--gray-400); }
        .search-btn { background: var(--blue); color: #fff; border: none; padding: 0 26px; font-size: 14px; font-weight: 700; cursor: pointer; font-family: inherit; display: flex; align-items: center; gap: 8px; transition: background .15s; white-space: nowrap; }
        .search-btn:hover { background: var(--blue-dark); }

        .filter-chips { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .chip { background: var(--white); border: 1.5px solid var(--gray-200); color: var(--gray-600); font-size: 13px; font-weight: 500; padding: 6px 16px; border-radius: 20px; cursor: pointer; transition: all .15s; font-family: inherit; }
        .chip:hover { border-color: var(--blue); color: var(--blue); }
        .chip.active { background: var(--blue); color: #fff; border-color: var(--blue); }

        /* ═══════════════════════
           FORMS
        ═══════════════════════ */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
        .form-control { width: 100%; padding: 11px 14px; border: 1.5px solid var(--gray-200); border-radius: var(--radius-md); font-size: 14px; color: var(--gray-900); background: var(--white); font-family: inherit; transition: border-color .15s, box-shadow .15s; outline: none; }
        .form-control:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(0,102,255,.1); }
        .form-control::placeholder { color: var(--gray-400); }
        .form-control.is-invalid { border-color: #dc2626; }
        .invalid-feedback { font-size: 12px; color: #dc2626; margin-top: 4px; }

        /* ═══════════════════════
           TIME SLOTS
        ═══════════════════════ */
        .time-slots { display: flex; flex-wrap: wrap; gap: 8px; margin: 16px 0; }
        .time-slot { padding: 8px 16px; border: 1.5px solid var(--gray-200); border-radius: var(--radius-md); background: var(--white); color: var(--gray-700); font-size: 13px; font-weight: 500; cursor: pointer; transition: all .15s; font-family: inherit; }
        .time-slot:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-light); }
        .time-slot.selected { background: var(--blue); border-color: var(--blue); color: #fff; box-shadow: var(--shadow-blue); }
        .time-slot.booked { background: var(--gray-100); border-color: var(--gray-200); color: var(--gray-300); cursor: not-allowed; text-decoration: line-through; }

        /* ═══════════════════════
           SECTION HEADINGS
        ═══════════════════════ */
        .section-header { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .section-title { font-size: 20px; font-weight: 700; color: var(--gray-900); letter-spacing: -0.02em; }
        .section-count { font-size: 14px; font-weight: 400; color: var(--gray-400); margin-left: 6px; }
        .section-eyebrow { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--blue); margin-bottom: 6px; }

        /* ═══════════════════════
           SUMMARY BOX
        ═══════════════════════ */
        .summary-box { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-xl); padding: 20px 24px; box-shadow: var(--shadow-sm); }
        .summary-row { display: flex; align-items: center; justify-content: space-between; padding: 9px 0; font-size: 14px; color: var(--gray-600); }
        .summary-row + .summary-row { border-top: 1px solid var(--gray-100); }
        .summary-total { font-size: 18px; font-weight: 700; color: var(--gray-900); }

        /* ═══════════════════════
           TABLES
        ═══════════════════════ */
        .table-wrapper { overflow-x: auto; border-radius: var(--radius-lg); border: 1px solid var(--gray-200); background: var(--white); }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th { background: var(--gray-100); padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--gray-500); border-bottom: 1px solid var(--gray-200); }
        tbody td { padding: 14px 16px; color: var(--gray-700); border-bottom: 1px solid var(--gray-100); }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--surface); }

        /* ═══════════════════════
           PAGINATION
        ═══════════════════════ */
        .pagination { display: flex; justify-content: center; align-items: center; gap: 4px; list-style: none; margin-top: 36px; }
        .pagination a, .pagination span { display: flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 10px; border: 1.5px solid var(--gray-200); border-radius: var(--radius-md); font-size: 14px; font-weight: 500; color: var(--gray-700); text-decoration: none; transition: all .15s; }
        .pagination a:hover { border-color: var(--blue); color: var(--blue); background: var(--blue-light); }
        .pagination .active span { background: var(--blue); color: #fff; border-color: var(--blue); }

        /* ═══════════════════════
           FOOTER
        ═══════════════════════ */
        footer { background: var(--navy); color: #fff; margin-top: auto; }

        .footer-top { max-width: 1200px; margin: 0 auto; padding: 52px 24px 36px; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 36px; }

        .footer-logo .logo-text { color: #fff; }
        .footer-brand-desc { color: var(--navy-400); font-size: 13px; line-height: 1.75; margin-top: 14px; max-width: 260px; }

        .footer-col-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--navy-100); margin-bottom: 16px; }
        .footer-col a { display: block; color: var(--navy-400); font-size: 13px; margin-bottom: 10px; transition: color .15s; }
        .footer-col a:hover { color: #fff; }

        .footer-bottom { border-top: 1px solid var(--navy-800); max-width: 1200px; margin: 0 auto; padding: 18px 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .footer-bottom-left { color: var(--navy-400); font-size: 12px; }
        .footer-links { display: flex; gap: 20px; }
        .footer-links a { color: var(--navy-400); font-size: 12px; transition: color .15s; }
        .footer-links a:hover { color: #fff; }

        /* ═══════════════════════
           RESPONSIVE
        ═══════════════════════ */
        @media (max-width: 960px) {
            .footer-top { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .main-nav { display: none; }
            .search-bar { flex-direction: column; }
            .search-field { border-right: none; border-bottom: 1px solid var(--gray-200); }
            .search-btn { padding: 14px; justify-content: center; }
            main { padding: 24px 16px; }
            .footer-top { grid-template-columns: 1fr; padding: 36px 16px 24px; }
            .topbar-inner { justify-content: center; gap: 14px; }
        }

        @media (max-width: 480px) {
            .header-right .btn-outline { display: none; }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- TOP UTILITY BAR --}}
    <div class="topbar">
        <div class="topbar-inner">
            <a href="/contact">Aide</a>
            <div class="topbar-sep"></div>
            <a href="#">Maroc 🇲🇦</a>
        </div>
    </div>

    {{-- MAIN HEADER --}}
    <header>
        <div class="header-inner">
            <div class="header-left">
                <a href="{{ route('home') }}" class="logo">
                    <div class="logo-icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <circle cx="9" cy="9" r="7" stroke="white" stroke-width="1.6"/>
                            <path d="M5.5 9 Q9 5 12.5 9 Q9 13 5.5 9Z" fill="white"/>
                        </svg>
                    </div>
                    <span class="logo-text">SportReserve</span>
                </a>

                <nav class="main-nav">
                    <a href="{{ route('home') }}">Accueil</a>
                    <a href="{{ route('terrains.index') }}">Terrains</a>
                    <a href="/contact">Contact</a>
                </nav>
            </div>

            <div class="header-right">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-badge">
                            <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
                                <path d="M6.5 1L8 5h4l-3.2 2.4L10 11 6.5 8.6 3 11l1.2-3.6L1 5h4z" fill="#003d99"/>
                            </svg>
                            Admin Panel
                        </a>
                    @elseif(Auth::user()->role === 'owner')
                        <a href="{{ route('owner.dashboard') }}" class="nav-badge">Owner Panel</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="nav-badge">Dashboard</a>
                    @endif

                    <a href="{{ route('reservations.my') }}" class="btn btn-outline">Mes réservations</a>

                    <div class="user-menu">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <span class="user-name">{{ explode(' ', Auth::user()->name)[0] }}</span>
                    </div>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="btn btn-outline">
                        Déconnexion
                    </a>
                @else
                    <a href="{{ route('login') }}"    class="btn btn-outline">Connexion</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Inscription</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main>

        @if(session('success'))
        <div class="alert alert-success" role="alert">
            <svg class="alert-icon" viewBox="0 0 18 18" fill="none">
                <circle cx="9" cy="9" r="8" fill="#059669"/>
                <path d="M5.5 9l2.5 2.5 4.5-4.5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ session('success') }}
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error" role="alert">
            <svg class="alert-icon" viewBox="0 0 18 18" fill="none">
                <circle cx="9" cy="9" r="8" fill="#dc2626"/>
                <path d="M6 6l6 6M12 6l-6 6" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            {{ session('error') }}
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
        @endif

        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer>
        <div class="footer-top">
            <div>
                <a href="{{ route('home') }}" class="logo footer-logo">
                    <div class="logo-icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <circle cx="9" cy="9" r="7" stroke="white" stroke-width="1.6"/>
                            <path d="M5.5 9 Q9 5 12.5 9 Q9 13 5.5 9Z" fill="white"/>
                        </svg>
                    </div>
                    <span class="logo-text">SportReserve</span>
                </a>
                <p class="footer-brand-desc">Réservez vos terrains de sport en ligne facilement. Plus de 200 terrains disponibles partout au Maroc.</p>
            </div>

            <div class="footer-col">
                <p class="footer-col-title">Sports</p>
                <a href="{{ route('terrains.index') }}">Football</a>
                <a href="{{ route('terrains.index') }}">Tennis</a>
                <a href="{{ route('terrains.index') }}">Basketball</a>
                <a href="{{ route('terrains.index') }}">Padel</a>
                <a href="{{ route('terrains.index') }}">Natation</a>
            </div>

            <div class="footer-col">
                <p class="footer-col-title">Villes</p>
                <a href="{{ route('terrains.index') }}">Casablanca</a>
                <a href="{{ route('terrains.index') }}">Rabat</a>
                <a href="{{ route('terrains.index') }}">Tanger</a>
                <a href="{{ route('terrains.index') }}">Marrakech</a>
                <a href="{{ route('terrains.index') }}">Fès</a>
            </div>

            <div class="footer-col">
                <p class="footer-col-title">Aide</p>
                <a href="/contact">Contact</a>
                <a href="/contact">FAQ</a>
                <a href="/contact">Conditions d'utilisation</a>
                <a href="/contact">Confidentialité</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span class="footer-bottom-left">© 2026 SportReserve. Tous droits réservés.</span>
            <div class="footer-links">
                <a href="/contact">Confidentialité</a>
                <a href="/contact">Cookies</a>
            </div>
        </div>
    </footer>

    <script>
        // Auto-dismiss alerts after 6 seconds
        setTimeout(function () {
            document.querySelectorAll('.alert').forEach(function (el) {
                el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-8px)';
                setTimeout(function () { el.remove(); }, 400);
            });
        }, 6000);

        // Active nav link highlight
        document.addEventListener('DOMContentLoaded', function () {
            const path = window.location.pathname;
            document.querySelectorAll('.main-nav a').forEach(function (link) {
                if (link.getAttribute('href') === path) link.classList.add('active');
            });
        });
    </script>

    @stack('scripts')
</body>

</html>