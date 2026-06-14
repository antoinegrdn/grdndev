<aside class="mf-sidebar" id="sidebar">
    {{-- Logo --}}
    <div class="mf-sidebar-logo">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <div class="mf-logo-icon">
                <i class="bi bi-tools"></i>
            </div>
            <span class="mf-logo-text fw-bold">MAINTFLOW</span>
        </a>
        <button class="btn btn-link d-xl-none text-white p-0 ms-auto" onclick="closeSidebar()">
            <i class="bi bi-x-lg fs-5"></i>
        </button>
    </div>

    {{-- Organization Info --}}
    <div class="mf-sidebar-org">
        <div class="mf-org-avatar">
            @if($currentOrg->logo)
                <img src="{{ asset('storage/' . $currentOrg->logo) }}" alt="{{ $currentOrg->name }}">
            @else
                <span>{{ strtoupper(substr($currentOrg->name, 0, 2)) }}</span>
            @endif
        </div>
        <div class="mf-org-info">
            <div class="mf-org-name">{{ $currentOrg->name }}</div>
            <div class="mf-org-plan">
                <span class="badge bg-primary-subtle text-primary">{{ ucfirst($currentOrg->plan) }}</span>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="mf-sidebar-nav">
        <div class="mf-nav-label">Principal</div>

        <a href="{{ route('dashboard') }}" class="mf-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('calendar.index') }}" class="mf-nav-item {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i>
            <span>Calendrier</span>
        </a>

        <a href="{{ route('interventions.index') }}" class="mf-nav-item {{ request()->routeIs('interventions.*') ? 'active' : '' }}">
            <i class="bi bi-wrench-adjustable"></i>
            <span>Interventions</span>
            @php
                $overdueCount = \App\Models\Intervention::forOrganization(auth()->user()->organization_id)
                    ->overdue()->count();
            @endphp
            @if($overdueCount > 0)
                <span class="mf-nav-badge">{{ $overdueCount }}</span>
            @endif
        </a>

        @if(auth()->user()->isOwnerOrAdmin())
        <div class="mf-nav-label mt-2">Gestion</div>

        <a href="{{ route('clients.index') }}" class="mf-nav-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Clients</span>
        </a>

        <a href="{{ route('equipements.index') }}" class="mf-nav-item {{ request()->routeIs('equipements.*') ? 'active' : '' }}">
            <i class="bi bi-cpu"></i>
            <span>Équipements</span>
        </a>

        <a href="{{ route('reminders.index') }}" class="mf-nav-item {{ request()->routeIs('reminders.*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span>Rappels</span>
            @php
                $reminderCount = \App\Models\Reminder::where('organization_id', auth()->user()->organization_id)
                    ->due()->count();
            @endphp
            @if($reminderCount > 0)
                <span class="mf-nav-badge bg-warning">{{ $reminderCount }}</span>
            @endif
        </a>
        @endif

        <div class="mf-nav-label mt-2">Compte</div>

        <a href="{{ route('settings.index') }}" class="mf-nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Paramètres</span>
        </a>

        <form action="{{ route('logout') }}" method="POST" class="mf-nav-item-form">
            @csrf
            <button type="submit" class="mf-nav-item w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </nav>

    {{-- User Profile --}}
    <div class="mf-sidebar-user">
        <div class="mf-user-avatar" style="background: {{ auth()->user()->color }}">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
            @else
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            @endif
        </div>
        <div class="mf-user-info">
            <div class="mf-user-name">{{ auth()->user()->name }}</div>
            <div class="mf-user-role small text-muted">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
        <a href="{{ route('settings.index') }}" class="btn btn-link p-0 ms-auto text-muted">
            <i class="bi bi-pencil fs-6"></i>
        </a>
    </div>
</aside>
