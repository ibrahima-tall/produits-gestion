<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ShopManager') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
    * { font-family: 'Poppins', sans-serif; }
    body {
        background-color: #0f0c29;
        background-image:
            radial-gradient(ellipse at 20% 50%, rgba(233,69,96,0.15) 0%, transparent 50%),
            radial-gradient(ellipse at 80% 20%, rgba(15,52,96,0.4) 0%, transparent 50%),
            radial-gradient(ellipse at 60% 80%, rgba(26,26,46,0.6) 0%, transparent 50%);
        min-height: 100vh;
        position: relative;
    }
    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image:
            url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e94560' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.4;
        pointer-events: none;
        z-index: 0;
    }
    body > * { position: relative; z-index: 1; }
    main { position: relative; z-index: 1; }

    .navbar-custom {
        background: rgba(15, 12, 41, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(233,69,96,0.3);
        box-shadow: 0 4px 30px rgba(0,0,0,0.5);
        padding: 12px 0;
    }
    .navbar-brand-text {
        font-size: 22px;
        font-weight: 700;
        color: #fff !important;
        letter-spacing: 1px;
    }
    .navbar-brand-text span { color: #e94560; }
    .nav-btn {
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff !important;
        border-radius: 25px;
        padding: 6px 18px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
        margin-left: 8px;
        backdrop-filter: blur(10px);
    }
    .nav-btn:hover, .nav-btn.active {
        background: #e94560;
        border-color: #e94560;
        color: #fff !important;
        box-shadow: 0 0 20px rgba(233,69,96,0.4);
    }
    .nav-btn-logout {
        background: rgba(233,69,96,0.15);
        border-color: rgba(233,69,96,0.5);
    }
    .user-badge {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 25px;
        padding: 6px 16px;
        color: #fff;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 8px;
        backdrop-filter: blur(10px);
    }
    .user-badge i { color: #e94560; }

    /* Cards avec effet verre */
    .card {
        background: rgba(255,255,255,0.95) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2) !important;
    }

    /* Titres de page */
    h2.page-title {
        color: #fff !important;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    h2.page-title span { color: #e94560; }
    .page-subtitle { color: rgba(255,255,255,0.6) !important; }

    /* Floating shapes déco */
    .deco-shape {
        position: fixed;
        border-radius: 50%;
        filter: blur(80px);
        pointer-events: none;
        z-index: 0;
    }
    .deco-1 {
        width: 400px; height: 400px;
        background: rgba(233,69,96,0.08);
        top: -100px; right: -100px;
    }
    .deco-2 {
        width: 300px; height: 300px;
        background: rgba(15,52,96,0.15);
        bottom: 100px; left: -100px;
    }
    .deco-3 {
        width: 200px; height: 200px;
        background: rgba(233,69,96,0.05);
        top: 50%; left: 40%;
    }
    /* Stats cards */
    .stat-card {
        background: rgba(255,255,255,0.07) !important;
        border: 1px solid rgba(255,255,255,0.12) !important;
        backdrop-filter: blur(15px);
        border-radius: 16px !important;
        color: #fff;
    }
    .stat-card .text-muted { color: rgba(255,255,255,0.5) !important; }
    .stat-card .fs-4 { color: #fff !important; }
    .stat-label { color: rgba(255,255,255,0.6); font-size:13px; }
</style>
</head>
<body>
    <div class="deco-shape deco-1"></div>
<div class="deco-shape deco-2"></div>
<div class="deco-shape deco-3"></div>
    <nav class="navbar navbar-custom">
        <div class="container">
            <a class="navbar-brand-text" href="{{ route('produits.index') }}">
                Shop<span>Manager</span>
            </a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @auth
                    <a href="{{ route('produits.index') }}" class="nav-btn {{ request()->routeIs('produits.*') ? 'active' : '' }}">
                        <i class="bi bi-grid me-1"></i> Admin
                    </a>
                    <a href="{{ route('boutique') }}" class="nav-btn {{ request()->routeIs('boutique') ? 'active' : '' }}">
                        <i class="bi bi-shop me-1"></i> Boutique
                    </a>
                    <div class="user-badge">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->name }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="nav-btn nav-btn-logout border-0">
                            <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>