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

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

{{-- Backdrop mobile --}}
<div id="sidebar-backdrop"></div>

@php
$inMaison  = request()->routeIs('calendar.*','tasks.*','meals.*','shopping.*','inventory.*','vehicles.*');
$inFamille = request()->routeIs('school.*','rewards.*','contacts.*','notes.*');
$inSante   = request()->routeIs('health.*');
$inAdmin   = request()->routeIs('documents.*','expenses.*','reminders.*','budget.*');
@endphp

{{-- Sidebar --}}
<nav id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-house-heart-fill me-2" style="color:#a5b4fc"></i>Life Manager</h5>
        @if(auth()->user()->currentHousehold())
            <small>{{ auth()->user()->currentHousehold()->name }}</small>
        @endif
    </div>
    <div class="sidebar-nav py-2">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}" class="nav-link @active('dashboard')">
            <i class="bi bi-grid-1x2-fill"></i> Tableau de bord
        </a>
        <a href="{{ route('search') }}" class="nav-link @active('search')">
            <i class="bi bi-search"></i> Recherche
        </a>

        {{-- 🏠 Maison --}}
        <button class="sidebar-group-toggle {{ $inMaison ? '' : 'collapsed' }}"
                data-bs-toggle="collapse" data-bs-target="#grp-maison"
                aria-expanded="{{ $inMaison ? 'true' : 'false' }}">
            <span><span class="sidebar-group-emoji">🏠</span> Maison</span>
            <i class="bi bi-chevron-down sidebar-chevron"></i>
        </button>
        <div id="grp-maison" class="collapse {{ $inMaison ? 'show' : '' }}">
            <a href="{{ route('calendar.index') }}" class="nav-link nav-link-sub @active('calendar.*')">
                <i class="bi bi-calendar3"></i> Calendrier
            </a>
            <a href="{{ route('tasks.index') }}" class="nav-link nav-link-sub @active('tasks.*')">
                <i class="bi bi-check2-square"></i> Tâches & Devoirs
            </a>
            <a href="{{ route('meals.index') }}" class="nav-link nav-link-sub @active('meals.*')">
                <i class="bi bi-egg-fried"></i> Repas
            </a>
            <a href="{{ route('shopping.index') }}" class="nav-link nav-link-sub @active('shopping.*')">
                <i class="bi bi-cart3"></i> Courses
            </a>
            <a href="{{ route('inventory.index') }}" class="nav-link nav-link-sub @active('inventory.*')">
                <i class="bi bi-boxes"></i> Inventaire
            </a>
            <a href="{{ route('vehicles.index') }}" class="nav-link nav-link-sub @active('vehicles.*')">
                <i class="bi bi-car-front"></i> Véhicules
            </a>
        </div>

        {{-- 👨‍👩‍👧 Famille --}}
        <button class="sidebar-group-toggle {{ $inFamille ? '' : 'collapsed' }}"
                data-bs-toggle="collapse" data-bs-target="#grp-famille"
                aria-expanded="{{ $inFamille ? 'true' : 'false' }}">
            <span><span class="sidebar-group-emoji">👨‍👩‍👧</span> Famille</span>
            <i class="bi bi-chevron-down sidebar-chevron"></i>
        </button>
        <div id="grp-famille" class="collapse {{ $inFamille ? 'show' : '' }}">
            <a href="{{ route('school.index') }}" class="nav-link nav-link-sub @active('school.*')">
                <i class="bi bi-mortarboard"></i> École
            </a>
            <a href="{{ route('rewards.index') }}" class="nav-link nav-link-sub @active('rewards.*')">
                <i class="bi bi-trophy"></i> Récompenses
            </a>
            <a href="{{ route('contacts.index') }}" class="nav-link nav-link-sub @active('contacts.*')">
                <i class="bi bi-person-lines-fill"></i> Contacts urgence
            </a>
            <a href="{{ route('notes.index') }}" class="nav-link nav-link-sub @active('notes.*')">
                <i class="bi bi-sticky"></i> Notes
            </a>
        </div>

        {{-- ❤️ Santé --}}
        <button class="sidebar-group-toggle {{ $inSante ? '' : 'collapsed' }}"
                data-bs-toggle="collapse" data-bs-target="#grp-sante"
                aria-expanded="{{ $inSante ? 'true' : 'false' }}">
            <span><span class="sidebar-group-emoji">❤️</span> Santé</span>
            <i class="bi bi-chevron-down sidebar-chevron"></i>
        </button>
        <div id="grp-sante" class="collapse {{ $inSante ? 'show' : '' }}">
            <a href="{{ route('health.index') }}" class="nav-link nav-link-sub @active('health.*')">
                <i class="bi bi-heart-pulse"></i> Santé
            </a>
        </div>

        {{-- 🗂 Administration --}}
        <button class="sidebar-group-toggle {{ $inAdmin ? '' : 'collapsed' }}"
                data-bs-toggle="collapse" data-bs-target="#grp-admin"
                aria-expanded="{{ $inAdmin ? 'true' : 'false' }}">
            <span><span class="sidebar-group-emoji">🗂</span> Administration</span>
            <i class="bi bi-chevron-down sidebar-chevron"></i>
        </button>
        <div id="grp-admin" class="collapse {{ $inAdmin ? 'show' : '' }}">
            <a href="{{ route('documents.index') }}" class="nav-link nav-link-sub @active('documents.*')">
                <i class="bi bi-folder2-open"></i> Documents
            </a>
            <a href="{{ route('expenses.index') }}" class="nav-link nav-link-sub @active('expenses.*')">
                <i class="bi bi-cash-stack"></i> Dépenses
            </a>
            <a href="{{ route('reminders.index') }}" class="nav-link nav-link-sub @active('reminders.*')">
                <i class="bi bi-bell"></i> Rappels
            </a>
        </div>

        {{-- Paramètres --}}
        <div class="sidebar-sep"></div>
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
    <main class="p-4 pb-5 pb-md-4">
        @yield('content')
    </main>
</div>

{{-- Mobile bottom navigation --}}
<nav id="bottom-nav" class="d-md-none">
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Accueil</span>
    </a>
    <a href="{{ route('calendar.index') }}" class="bottom-nav-item {{ $inMaison ? 'active' : '' }}">
        <i class="bi bi-house-fill"></i>
        <span>Maison</span>
    </a>
    <a href="{{ route('school.index') }}" class="bottom-nav-item {{ $inFamille ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i>
        <span>Famille</span>
    </a>
    <a href="{{ route('health.index') }}" class="bottom-nav-item {{ $inSante ? 'active' : '' }}">
        <i class="bi bi-heart-pulse-fill"></i>
        <span>Santé</span>
    </a>
    <a href="{{ route('documents.index') }}" class="bottom-nav-item {{ $inAdmin ? 'active' : '' }}">
        <i class="bi bi-folder2-open"></i>
        <span>Admin</span>
    </a>
</nav>

@stack('scripts')
</body>
</html>
