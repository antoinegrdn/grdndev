<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Connexion') — MAINTFLOW</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css'])
</head>
<body class="mf-auth-body">
    <div class="mf-auth-container">
        {{-- Left Panel --}}
        <div class="mf-auth-panel d-none d-lg-flex">
            <div class="mf-auth-panel-content">
                <div class="mf-auth-logo mb-5">
                    <div class="mf-logo-icon me-2"><i class="bi bi-tools"></i></div>
                    <span class="fw-bold fs-4 text-white">MAINTFLOW</span>
                </div>
                <h2 class="text-white fw-bold mb-3">Toutes vos interventions organisées automatiquement.</h2>
                <p class="text-white-50 mb-5">Gérez clients, techniciens, plannings et rapports depuis une seule plateforme professionnelle.</p>

                <div class="mf-auth-features">
                    <div class="mf-auth-feature">
                        <div class="mf-auth-feature-icon"><i class="bi bi-calendar-check"></i></div>
                        <div>
                            <div class="text-white fw-semibold">Planning intelligent</div>
                            <div class="text-white-50 small">Calendrier drag & drop, rappels automatiques</div>
                        </div>
                    </div>
                    <div class="mf-auth-feature">
                        <div class="mf-auth-feature-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                        <div>
                            <div class="text-white fw-semibold">Rapports PDF</div>
                            <div class="text-white-50 small">Générés automatiquement avec photos et signature</div>
                        </div>
                    </div>
                    <div class="mf-auth-feature">
                        <div class="mf-auth-feature-icon"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="text-white fw-semibold">Multi-techniciens</div>
                            <div class="text-white-50 small">Assignation, suivi et historique par technicien</div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <div class="d-flex -gap-2 flex-wrap gap-3">
                        <div class="mf-stat-pill"><strong>+500</strong> entreprises</div>
                        <div class="mf-stat-pill"><strong>4.9/5</strong> satisfaction</div>
                        <div class="mf-stat-pill"><strong>14 jours</strong> gratuits</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Form --}}
        <div class="mf-auth-form">
            <div class="mf-auth-form-inner">
                <a href="{{ route('home') }}" class="mf-mobile-logo d-lg-none mb-4 text-decoration-none d-flex align-items-center gap-2">
                    <div class="mf-logo-icon"><i class="bi bi-tools"></i></div>
                    <span class="fw-bold">MAINTFLOW</span>
                </a>

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @vite(['resources/js/app.js'])
</body>
</html>
