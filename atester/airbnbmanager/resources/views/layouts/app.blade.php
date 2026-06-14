<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Airbnb Ops Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --ink:#17201b;
            --muted:#69746f;
            --paper:#fffdf8;
            --line:#e9e2d8;
            --sage:#58756a;
            --sage-dark:#263f37;
            --coral:#d96a4a;
            --coral-dark:#bd5336;
            --gold:#d8a84f;
            --side:#16231f;
            --side-soft:#21342e;
        }

        body {
            min-height:100vh;
            color:var(--ink);
            background:
                linear-gradient(140deg, rgba(255,253,248,.96), rgba(247,241,231,.88) 45%, rgba(233,241,236,.92)),
                #f8f4ec;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            letter-spacing:0;
        }

        .app-shell::before {
            content:"";
            position:fixed;
            inset:0;
            pointer-events:none;
            background-image:linear-gradient(rgba(23,32,27,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(23,32,27,.03) 1px, transparent 1px);
            background-size:42px 42px;
            mask-image:linear-gradient(to bottom, rgba(0,0,0,.8), transparent 70%);
        }

        .sidebar {
            width:280px;
            min-height:100vh;
            background:linear-gradient(180deg, var(--side), #101816);
            border-right:1px solid rgba(255,255,255,.08);
            box-shadow:18px 0 50px rgba(30,39,35,.16);
            position:sticky;
            top:0;
        }

        .brand-mark {
            width:42px;
            height:42px;
            border-radius:12px;
            display:grid;
            place-items:center;
            background:linear-gradient(135deg, var(--coral), var(--gold));
            color:#fff;
            font-weight:800;
            box-shadow:0 12px 28px rgba(217,106,74,.28);
        }

        .brand-title { color:#fff; line-height:1.05; }
        .brand-subtitle { color:#b7c4bd; font-size:.78rem; }

        .sidebar a {
            color:#c9d6cf;
            text-decoration:none;
            display:flex;
            align-items:center;
            gap:.7rem;
            padding:.78rem .9rem;
            border-radius:14px;
            margin-bottom:.22rem;
            font-weight:600;
            transition:background .16s ease, color .16s ease, transform .16s ease;
        }

        .sidebar a::before {
            content:"";
            width:8px;
            height:8px;
            border-radius:99px;
            background:rgba(255,255,255,.22);
            flex:0 0 auto;
        }

        .sidebar a:hover {
            color:#fff;
            background:rgba(255,255,255,.08);
            transform:translateX(2px);
        }

        .sidebar a.active {
            color:#fff;
            background:linear-gradient(135deg, rgba(217,106,74,.92), rgba(88,117,106,.8));
            box-shadow:0 14px 32px rgba(0,0,0,.22);
        }

        .sidebar a.active::before { background:#fff; }
        .content { min-width:0; position:relative; }

        .topbar {
            background:rgba(255,253,248,.82);
            border-bottom:1px solid rgba(218,207,193,.8);
            backdrop-filter:blur(16px);
        }

        .page-wrap { max-width:1440px; margin:0 auto; }

        .card {
            border:1px solid rgba(220,210,195,.82);
            border-radius:18px;
            background:rgba(255,253,248,.86);
            box-shadow:0 18px 45px rgba(70,55,38,.08);
        }

        .card h2,.card h3 { color:var(--sage-dark); }

        .btn {
            border-radius:12px;
            font-weight:700;
            padding:.62rem 1rem;
        }

        .btn-primary {
            --bs-btn-bg:var(--coral);
            --bs-btn-border-color:var(--coral);
            --bs-btn-hover-bg:var(--coral-dark);
            --bs-btn-hover-border-color:var(--coral-dark);
            --bs-btn-active-bg:var(--coral-dark);
            --bs-btn-active-border-color:var(--coral-dark);
            box-shadow:0 12px 26px rgba(217,106,74,.22);
        }

        .btn-outline-secondary {
            --bs-btn-color:var(--sage-dark);
            --bs-btn-border-color:#cfc6ba;
            --bs-btn-hover-bg:var(--sage-dark);
            --bs-btn-hover-border-color:var(--sage-dark);
        }

        .form-control,.form-select {
            border-radius:12px;
            border-color:#d9d0c3;
            background-color:#fffefa;
            padding:.72rem .85rem;
        }

        .form-control:focus,.form-select:focus {
            border-color:var(--sage);
            box-shadow:0 0 0 .22rem rgba(88,117,106,.14);
        }

        .form-label {
            color:#44514b;
            font-weight:700;
            font-size:.9rem;
        }

        .table {
            --bs-table-bg:transparent;
            --bs-table-hover-bg:rgba(88,117,106,.06);
            margin-bottom:0;
        }

        .table td,.table th { vertical-align:middle; }
        .table thead th {
            color:#6b756f;
            font-size:.78rem;
            text-transform:uppercase;
            letter-spacing:.04em;
            border-bottom-color:#ddd3c6;
        }

        .table tbody td { border-color:#eee5da; }
        .badge { border-radius:999px; padding:.48rem .68rem; }
        .text-muted { color:var(--muted)!important; }

        .alert {
            border:0;
            border-radius:14px;
            box-shadow:0 12px 30px rgba(70,55,38,.08);
        }

        .metric-card {
            overflow:hidden;
            position:relative;
            min-height:132px;
        }

        .metric-card::after {
            content:"";
            position:absolute;
            right:18px;
            bottom:18px;
            width:52px;
            height:7px;
            border-radius:99px;
            background:linear-gradient(90deg, var(--coral), var(--gold), var(--sage));
            opacity:.65;
        }

        .metric-label {
            color:var(--muted);
            font-weight:800;
            text-transform:uppercase;
            font-size:.74rem;
            letter-spacing:.08em;
        }

        .metric-value {
            font-size:2.55rem;
            font-weight:850;
            color:var(--sage-dark);
            line-height:1;
            margin-top:.55rem;
        }

        .page-hero {
            border:1px solid rgba(220,210,195,.8);
            border-radius:24px;
            padding:1.35rem;
            background:
                linear-gradient(135deg, rgba(255,253,248,.95), rgba(236,244,239,.82)),
                #fffdf8;
            box-shadow:0 22px 60px rgba(70,55,38,.08);
        }

        .page-hero h1 { font-weight:850; color:var(--sage-dark); }

        .auth-page {
            min-height:100vh;
            display:grid;
            place-items:center;
            padding:2rem 1rem;
        }

        .auth-card {
            overflow:hidden;
            border-radius:26px;
            max-width:980px;
            width:100%;
            background:#fffdf8;
            border:1px solid rgba(220,210,195,.9);
            box-shadow:0 30px 90px rgba(45,35,24,.16);
        }

        .auth-story {
            min-height:100%;
            padding:2.2rem;
            color:#fff;
            background:
                linear-gradient(160deg, rgba(22,35,31,.94), rgba(38,63,55,.9)),
                var(--side);
        }

        .auth-story .brand-mark { margin-bottom:1.2rem; }
        .auth-story h1 { font-weight:850; }
        .auth-story p { color:#d4ddd7; }

        @media (max-width:991.98px) {
            .page-wrap { max-width:none; }
            .topbar { position:sticky; top:0; z-index:20; }
            .auth-story { min-height:auto; }
        }
    </style>
</head>
<body class="app-shell">
<div class="{{ auth()->check() ? 'd-flex' : 'auth-page' }}">
    @auth
        <aside class="sidebar p-3 d-none d-lg-block">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="brand-mark">AO</div>
                <div>
                    <div class="brand-title fw-bold fs-5">AIRBNB OPS</div>
                    <div class="brand-subtitle">Manager terrain</div>
                </div>
            </div>
            @php($links = [
                'dashboard' => ['Dashboard', 'dashboard'],
                'properties.index' => ['Biens', 'properties.*'],
                'reservations.index' => ['Reservations', 'reservations.*'],
                'revenues.index' => ['Revenus', 'revenues.*'],
                'tasks.index' => ['Taches', 'tasks.*'],
                'tasks.planning' => ['Planning', 'tasks.planning'],
                'incidents.index' => ['Incidents', 'incidents.*'],
                'stocks.index' => ['Stock', 'stocks.*'],
                'message-templates.index' => ['Messages', 'message-templates.*'],
                'team.index' => ['Equipe', 'team.*'],
            ])
            @foreach($links as $route => [$label, $pattern])
                <a class="{{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
            @endforeach
        </aside>
    @endauth
    <main class="content flex-grow-1">
        @auth
            <nav class="navbar navbar-expand-lg topbar px-3">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="mobileNav">
                    <div class="navbar-nav d-lg-none">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="nav-link" href="{{ route('properties.index') }}">Biens</a>
                        <a class="nav-link" href="{{ route('reservations.index') }}">Reservations</a>
                        <a class="nav-link" href="{{ route('revenues.index') }}">Revenus</a>
                        <a class="nav-link" href="{{ route('tasks.index') }}">Taches</a>
                        <a class="nav-link" href="{{ route('incidents.index') }}">Incidents</a>
                        <a class="nav-link" href="{{ route('stocks.index') }}">Stock</a>
                    </div>
                </div>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="small text-muted">{{ auth()->user()->name }} - {{ auth()->user()->is_subscribed ? 'Abonne' : 'Gratuit' }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Deconnexion</button></form>
                </div>
            </nav>
        @endauth
        <div class="page-wrap p-3 p-lg-4">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-danger"><strong>Erreur :</strong> verifiez les champs du formulaire.</div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
