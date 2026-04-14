<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Life Manager') – Life Manager</title>

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#4f46e5">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Life Manager">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4f46e5;
            --primary-light: #eef2ff;
        }
        body { background: #f8f9fa; font-family: 'Segoe UI', system-ui, sans-serif; }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: #1e1b4b;
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        #sidebar .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 1rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.15) transparent;
        }
        #sidebar .sidebar-nav::-webkit-scrollbar { width: 4px; }
        #sidebar .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 4px; }
        #sidebar .sidebar-footer {
            flex-shrink: 0;
            border-top: 1px solid rgba(255,255,255,.1);
            padding: .75rem 1rem;
        }
        #sidebar .brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        #sidebar .brand h5 { color: #fff; font-weight: 700; margin: 0; letter-spacing: .5px; }
        #sidebar .brand small { color: #a5b4fc; font-size: .75rem; }
        #sidebar .nav-link {
            color: #c7d2fe;
            padding: .65rem 1.25rem;
            border-radius: 8px;
            margin: 2px 10px;
            font-size: .9rem;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: all .2s;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        #sidebar .nav-link i { font-size: 1.1rem; width: 20px; text-align: center; }
        #sidebar .section-label {
            color: #818cf8;
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: .75rem 1.5rem .25rem;
        }

        /* Main */
        #main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: .75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Cards */
        .card { border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .card-header { background: #fff; border-bottom: 1px solid #f3f4f6; border-radius: 12px 12px 0 0 !important; }

        /* Badges catégories */
        .badge-administratif { background: #dbeafe; color: #1d4ed8; }
        .badge-sante         { background: #dcfce7; color: #15803d; }
        .badge-logement      { background: #fef9c3; color: #854d0e; }
        .badge-travail       { background: #fce7f3; color: #9d174d; }
        .badge-enfants       { background: #ede9fe; color: #5b21b6; }
        .badge-autre         { background: #f3f4f6; color: #374151; }

        /* Stat cards */
        .stat-card {
            border-radius: 16px;
            padding: 1.25rem;
            border: none;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        /* Priority */
        .priority-high   { border-left: 3px solid #ef4444; }
        .priority-medium { border-left: 3px solid #f59e0b; }
        .priority-low    { border-left: 3px solid #10b981; }

        /* Mobile */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
        /* Backdrop sidebar mobile */
        #sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 999;
        }
        #sidebar-backdrop.show { display: block; }
        /* Modales responsive */
        @media (max-width: 576px) {
            .modal-dialog { margin: .5rem; max-width: calc(100vw - 1rem) !important; }
            .modal-lg, .modal-xl { max-width: calc(100vw - 1rem) !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Backdrop mobile --}}
<div id="sidebar-backdrop"></div>

{{-- Sidebar --}}
<nav id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-house-heart-fill me-2 text-indigo-400"></i>Life Manager</h5>
        @if(auth()->user()->currentHousehold())
            <small>{{ auth()->user()->currentHousehold()->name }}</small>
        @endif
    </div>
    <div class="sidebar-nav py-2">
        <div class="section-label">Principal</div>
        <a href="{{ route('dashboard') }}" class="nav-link @active('dashboard')">
            <i class="bi bi-grid-1x2-fill"></i> Tableau de bord
        </a>
        <a href="{{ route('search') }}" class="nav-link @active('search')">
            <i class="bi bi-search"></i> Recherche
        </a>
        <div class="section-label">Organisation</div>
        <a href="{{ route('calendar.index') }}" class="nav-link @active('calendar.*')">
            <i class="bi bi-calendar3"></i> Calendrier
        </a>
        <a href="{{ route('tasks.index') }}" class="nav-link @active('tasks.*')">
            <i class="bi bi-check2-square"></i> Tâches & Devoirs
        </a>
        <a href="{{ route('reminders.index') }}" class="nav-link @active('reminders.*')">
            <i class="bi bi-bell"></i> Rappels
        </a>
        <a href="{{ route('notes.index') }}" class="nav-link @active('notes.*')">
            <i class="bi bi-sticky"></i> Notes
        </a>
        <div class="section-label">Famille</div>
        <a href="{{ route('documents.index') }}" class="nav-link @active('documents.*')">
            <i class="bi bi-folder2-open"></i> Documents
        </a>
        <a href="{{ route('expenses.index') }}" class="nav-link @active('expenses.*')">
            <i class="bi bi-cash-stack"></i> Dépenses
        </a>
        <a href="{{ route('meals.index') }}" class="nav-link @active('meals.*')">
            <i class="bi bi-egg-fried"></i> Repas
        </a>
        <a href="{{ route('shopping.index') }}" class="nav-link @active('shopping.*')">
            <i class="bi bi-cart3"></i> Courses
        </a>
        <a href="{{ route('school.index') }}" class="nav-link @active('school.*')">
            <i class="bi bi-mortarboard"></i> École
        </a>
        <a href="{{ route('rewards.index') }}" class="nav-link @active('rewards.*')">
            <i class="bi bi-trophy"></i> Récompenses
        </a>
        <div class="section-label">Maison & Santé</div>
        <a href="{{ route('health.index') }}" class="nav-link @active('health.*')">
            <i class="bi bi-heart-pulse"></i> Santé
        </a>
        <a href="{{ route('vehicles.index') }}" class="nav-link @active('vehicles.*')">
            <i class="bi bi-car-front"></i> Véhicules
        </a>
        <a href="{{ route('inventory.index') }}" class="nav-link @active('inventory.*')">
            <i class="bi bi-boxes"></i> Inventaire
        </a>
        <a href="{{ route('contacts.index') }}" class="nav-link @active('contacts.*')">
            <i class="bi bi-person-lines-fill"></i> Contacts urgence
        </a>
        <div class="section-label">Paramètres</div>
        <a href="{{ route('profile.edit') }}" class="nav-link @active('profile.*')">
            <i class="bi bi-person-circle"></i> Mon profil
        </a>
        <a href="{{ route('household.settings') }}" class="nav-link @active('household.*')">
            <i class="bi bi-people"></i> Mon foyer
        </a>
    </div>
    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="nav-link w-100 text-start border-0" style="background:none;color:#c7d2fe">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>
</nav>

{{-- Main --}}
<div id="main-content">
    {{-- Topbar --}}
    <div class="topbar d-flex align-items-center justify-content-between">
        <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="d-flex align-items-center gap-3 ms-auto">
            {{-- Bouton installation PWA (masqué par défaut, affiché par JS si disponible) --}}
            <button id="pwa-install-btn" class="btn btn-sm btn-outline-primary d-none" title="Installer l'application">
                <i class="bi bi-download me-1"></i><span class="d-none d-md-inline">Installer l'app</span>
            </button>
            <div class="dropdown">
                <button class="btn btn-light btn-sm d-flex align-items-center gap-2 px-3"
                        type="button" data-bs-toggle="dropdown">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                         style="width:30px;height:30px;font-size:.8rem;font-weight:600;background:{{ auth()->user()->avatar_color ?? '#4f46e5' }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline small fw-semibold">{{ auth()->user()->name }}</span>
                    <i class="bi bi-chevron-down" style="font-size:.7rem"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <div class="dropdown-item-text py-2">
                            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ auth()->user()->email }}</div>
                            @if(auth()->user()->hasVerifiedEmail())
                                <span class="badge bg-success bg-opacity-10 text-success mt-1" style="font-size:.65rem">
                                    <i class="bi bi-check-circle me-1"></i>Email vérifié
                                </span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning mt-1" style="font-size:.65rem">
                                    <i class="bi bi-exclamation-circle me-1"></i>Email non vérifié
                                </span>
                            @endif
                        </div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item small" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-circle me-2"></i>Mon profil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item small" href="{{ route('password.change') }}">
                            <i class="bi bi-lock me-2"></i>Changer le mot de passe
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item small text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ $errors->first() }}
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <main class="p-4">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mobile sidebar toggle
    const sidebar   = document.getElementById('sidebar');
    const backdrop  = document.getElementById('sidebar-backdrop');
    function openSidebar()  { sidebar.classList.add('show');    backdrop.classList.add('show'); }
    function closeSidebar() { sidebar.classList.remove('show'); backdrop.classList.remove('show'); }
    document.getElementById('sidebarToggle')?.addEventListener('click', openSidebar);
    backdrop.addEventListener('click', closeSidebar);
    // Fermer la sidebar quand on clique sur un lien (mobile)
    sidebar.querySelectorAll('.nav-link').forEach(l => l.addEventListener('click', () => {
        if (window.innerWidth < 768) closeSidebar();
    }));

    // ── Service Worker ────────────────────────────────────────────────────────
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }

    // ── Bouton d'installation PWA ─────────────────────────────────────────────
    let deferredPrompt = null;
    const installBtn = document.getElementById('pwa-install-btn');

    window.addEventListener('beforeinstallprompt', e => {
        e.preventDefault();
        deferredPrompt = e;
        if (installBtn) installBtn.classList.remove('d-none');
    });

    installBtn?.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        deferredPrompt = null;
        if (outcome === 'accepted') installBtn.classList.add('d-none');
    });

    window.addEventListener('appinstalled', () => {
        if (installBtn) installBtn.classList.add('d-none');
        deferredPrompt = null;
    });
</script>
@stack('scripts')
</body>
</html>
