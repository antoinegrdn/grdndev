<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — MAINTFLOW</title>
    <meta name="description" content="@yield('meta_description', 'Gérez vos interventions, clients et techniciens avec MAINTFLOW.')">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- FullCalendar -->
    @stack('head-styles')
    <!-- Custom CSS -->
    @vite(['resources/css/app.css'])
</head>
<body class="mf-body">

    {{-- Sidebar --}}
    @include('layouts.partials.sidebar')

    {{-- Main --}}
    <div class="mf-main" id="mainContent">

        {{-- Top Navbar --}}
        @include('layouts.partials.topbar')

        {{-- Trial Banner --}}
        @if(auth()->user()->organization->isOnTrial())
            @php $days = \App\Services\SubscriptionService::class; @endphp
            <div class="alert alert-warning alert-dismissible fade show rounded-0 mb-0 py-2 border-0 border-bottom text-center" role="alert" id="trialBanner">
                <i class="bi bi-clock me-1"></i>
                <strong>Période d'essai</strong> — Il vous reste
                <strong>{{ now()->diffInDays(auth()->user()->organization->trial_ends_at) }} jours</strong>.
                <a href="{{ route('pricing') }}" class="btn btn-sm btn-warning ms-2 py-0 px-2">Choisir un plan</a>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Page Content --}}
        <main class="mf-content">
            {{-- Flash Messages --}}
            @include('layouts.partials.flash')

            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="mf-footer text-muted small">
            <span>© {{ date('Y') }} MAINTFLOW</span>
            <span class="mx-2">·</span>
            <span>v1.0.0</span>
        </footer>
    </div>

    {{-- Mobile sidebar overlay --}}
    <div class="mf-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>
</html>
