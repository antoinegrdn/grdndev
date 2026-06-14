<header class="mf-topbar">
    {{-- Mobile menu toggle --}}
    <button class="btn btn-link d-xl-none p-1 me-2" onclick="openSidebar()" aria-label="Menu">
        <i class="bi bi-list fs-4 text-body"></i>
    </button>

    {{-- Page Title --}}
    <div class="mf-topbar-title">
        @yield('page-title')
    </div>

    {{-- Spacer --}}
    <div class="flex-grow-1"></div>

    {{-- Quick Action --}}
    @hasSection('quick-action')
        @yield('quick-action')
    @endif

    {{-- Notifications Bell --}}
    <div class="dropdown ms-2">
        <button class="btn btn-ghost-secondary position-relative" data-bs-toggle="dropdown" aria-label="Notifications">
            <i class="bi bi-bell fs-5"></i>
            @php
                $notifCount = auth()->user()->unreadNotifications()->count();
            @endphp
            @if($notifCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px">{{ $notifCount }}</span>
            @endif
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="min-width:320px">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <strong class="small">Notifications</strong>
                @if($notifCount > 0)
                    <a href="#" class="small text-primary text-decoration-none mark-all-read">Tout marquer lu</a>
                @endif
            </div>
            <div class="notif-list" style="max-height:320px;overflow-y:auto">
                @forelse(auth()->user()->unreadNotifications()->limit(8)->get() as $notif)
                    <div class="notif-item p-3 border-bottom bg-primary-subtle">
                        <div class="small fw-semibold">{{ $notif->data['title'] ?? 'Notification' }}</div>
                        <div class="small text-muted">{{ $notif->data['message'] ?? '' }}</div>
                        <div class="x-small text-muted mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-bell-slash d-block fs-3 mb-2"></i>
                        Aucune notification
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- User menu --}}
    <div class="dropdown ms-2">
        <button class="btn btn-ghost-secondary d-flex align-items-center gap-2 px-2" data-bs-toggle="dropdown">
            <div class="mf-topbar-avatar" style="background: {{ auth()->user()->color }}">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="">
                @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                @endif
            </div>
            <span class="d-none d-md-block small fw-medium">{{ auth()->user()->name }}</span>
            <i class="bi bi-chevron-down small"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><div class="dropdown-header">
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                <div class="small text-muted">{{ auth()->user()->email }}</div>
            </div></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Paramètres</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</button>
                </form>
            </li>
        </ul>
    </div>
</header>
