<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') – Life Manager</title>

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1e1b4b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Life Manager">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%); min-height: 100vh;">
    <div class="container" style="max-width:420px">
        <div class="text-center mb-4">
            <div class="brand-icon"><i class="bi bi-house-heart-fill"></i></div>
            <h4 class="text-white fw-bold">Life Manager</h4>
            <p class="text-white-50 small">Gérez votre vie de famille</p>
        </div>
        <div class="card auth-card p-4">
            @yield('content')
        </div>
    </div>
</body>
</html>
