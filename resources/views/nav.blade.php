<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'MENET-FP — Courriers')</title>
    <link rel="shortcut icon" href="{{ asset('images/menet-logo.jpeg') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet"/>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        :root{
            --vert:#1a4a1a;--vert-hover:#143d14;--vert-clair:#e8f0e8;
            --orange:#d4640a;--creme:#f5f2ec;--blanc:#fff;
            --bordure:#e0ddd5;--texte:#222;--muted:#888;--sidebar-w:240px;
        }
        body{font-family:'Source Sans 3',sans-serif;background:var(--creme);color:var(--texte);display:flex;min-height:100vh;}

        /* SIDEBAR */
        .sidebar{
            width:var(--sidebar-w);min-height:100vh;background:var(--vert);
            display:flex;flex-direction:column;position:fixed;left:0;top:0;z-index:100;
        }
        .sidebar-brand{
            padding:1.4rem 1.2rem;border-bottom:1px solid rgba(255,255,255,0.1);
            display:flex;align-items:center;gap:10px;
        }
        .sidebar-brand img{width:38px;height:38px;object-fit:contain;border-radius:6px;background:#fff;padding:3px;}
        .brand-text{display:flex;flex-direction:column;}
        .brand-name{font-size:0.8rem;font-weight:600;color:#fff;line-height:1.2;}
        .brand-sub{font-size:0.65rem;color:rgba(255,255,255,0.55);margin-top:1px;}

        .sidebar-menu{flex:1;padding:1rem 0;overflow-y:auto;}
        .menu-section{font-size:0.6rem;font-weight:600;color:rgba(255,255,255,0.35);
            text-transform:uppercase;letter-spacing:0.1em;padding:0.8rem 1.2rem 0.3rem;}
        .menu-item{
            display:flex;align-items:center;gap:10px;
            padding:0.6rem 1.2rem;font-size:0.82rem;color:rgba(255,255,255,0.7);
            text-decoration:none;border-left:3px solid transparent;
            transition:all 0.15s;
        }
        .menu-item:hover{background:rgba(255,255,255,0.07);color:#fff;}
        .menu-item.active{background:rgba(255,255,255,0.12);color:#fff;border-left-color:var(--orange);}
        .menu-item svg{width:16px;height:16px;flex-shrink:0;}
        .menu-badge{margin-left:auto;background:var(--orange);color:#fff;
            font-size:0.65rem;font-weight:600;padding:1px 7px;border-radius:20px;}

        .sidebar-user{
            padding:1rem 1.2rem;border-top:1px solid rgba(255,255,255,0.1);
            display:flex;align-items:center;gap:10px;
        }
        .user-avatar{
            width:34px;height:34px;border-radius:50%;background:var(--orange);
            display:flex;align-items:center;justify-content:center;
            font-size:0.75rem;font-weight:600;color:#fff;flex-shrink:0;
        }
        .user-info{flex:1;min-width:0;}
        .user-name{font-size:0.78rem;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .user-role{font-size:0.65rem;color:rgba(255,255,255,0.5);margin-top:1px;}
        .logout-btn{
            background:none;border:none;cursor:pointer;color:rgba(255,255,255,0.4);
            padding:4px;border-radius:4px;display:flex;
        }
        .logout-btn:hover{color:#fff;background:rgba(255,255,255,0.1);}
        .logout-btn svg{width:16px;height:16px;}

        /* MAIN */
        .main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;}
        .topbar{
            background:#fff;border-bottom:1px solid var(--bordure);
            padding:0.85rem 1.8rem;display:flex;align-items:center;justify-content:space-between;
            position:sticky;top:0;z-index:50;
        }
        .topbar-title{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--vert);font-weight:600;}
        .topbar-right{display:flex;align-items:center;gap:12px;}
        .topbar-date{font-size:0.75rem;color:var(--muted);}

        .page-content{padding:1.8rem;flex:1;}

        /* Alertes flash */
        .flash{display:flex;align-items:center;gap:10px;padding:10px 16px;border-radius:8px;
            font-size:0.82rem;margin-bottom:1.2rem;}
        .flash svg{width:16px;height:16px;flex-shrink:0;}
        .flash-info{background:#eff6ff;border:1px solid #bfdbfe;color:#1e40af;}
        .flash-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;}
        .flash-error{background:#fff5f5;border:1px solid #f5c5c5;color:#c0392b;}
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('images/menet-logo.jpeg') }}" alt="MENET-FP"/>
        <div class="brand-text">
            <span class="brand-name">MENET-FP</span>
            <span class="brand-sub">Gestion des Courriers</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-section">Principal</div>
        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Tableau de bord
        </a>

        <div class="menu-section">Courriers</div>
        <a href="{{ route('courriers.entrants.index') }}" class="menu-item {{ request()->routeIs('courriers.entrants.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 16l-4-4-4 4m8-8l-4-4-4 4M12 12V21"/></svg>
            Courriers entrants
        </a>
        <a href="{{ route('courriers.sortants.index') }}" class="menu-item {{ request()->routeIs('courriers.sortants.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 16l4-4 4 4M8 8l4 4 4-4M12 12V3"/></svg>
            Courriers sortants
        </a>
        <a href="{{ route('courriers.recherche') }}" class="menu-item {{ request()->routeIs('courriers.recherche') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            Recherche
        </a>

        @if(Auth::guard('utilisateur')->user()->isAdmin() || Auth::guard('utilisateur')->user()->isAgentCourrier())
        <div class="menu-section">Rapports</div>
        <a href="{{ route('rapports.index') }}" class="menu-item {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Statistiques
        </a>
        @endif

        @if(Auth::guard('utilisateur')->user()->isAdmin())
        <div class="menu-section">Administration</div>
        <a href="{{ route('admin.utilisateurs.index') }}" class="menu-item {{ request()->routeIs('admin.utilisateurs.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            Utilisateurs
        </a>
        <a href="{{ route('admin.services.index') }}" class="menu-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Services
        </a>
        @endif
    </nav>

    <div class="sidebar-user">
        @php $u = Auth::guard('utilisateur')->user(); @endphp
        <div class="user-avatar">{{ strtoupper(substr($u->prenom,0,1).substr($u->nom,0,1)) }}</div>
        <div class="user-info">
            <div class="user-name">{{ $u->prenom }} {{ $u->nom }}</div>
            <div class="user-role">{{ str_replace('_',' ',$u->role) }}</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn" title="Déconnexion">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<main class="main">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Tableau de bord')</div>
        <div class="topbar-right">
            <span class="topbar-date">{{ now()->translatedFormat('l d F Y') }}</span>
        </div>
    </div>

    <div class="page-content">
        @if(session('info'))
            <div class="flash flash-info">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                {{ session('info') }}
            </div>
        @endif
        @if(session('success'))
            <div class="flash flash-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flash flash-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</main>

@stack('scripts')
</body>
</html>