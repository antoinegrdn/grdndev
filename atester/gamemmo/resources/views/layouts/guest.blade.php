<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') – LifeQuest RPG</title>

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1a1208">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="LifeQuest">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page-bg d-flex align-items-center justify-content-center">
    <div class="container" style="max-width:440px">

        {{-- Logo & titre --}}
        <div class="text-center mb-4">
            <div class="brand-icon mx-auto mb-3">
                <span style="font-size:2rem">⚔</span>
            </div>
            <h1 style="font-family:'Press Start 2P',monospace;font-size:.75rem;color:#f0d060;text-shadow:2px 2px 0 #0a0804;letter-spacing:1px;line-height:1.8">
                LIFEQUEST RPG
            </h1>
            <p style="font-family:'VT323',monospace;color:#c0a878;font-size:1.1rem;letter-spacing:1px;margin-top:.25rem">
                Gérez votre Royaume, vivez votre Épopée
            </p>
        </div>

        {{-- Carte parchemin --}}
        <div class="card auth-card p-4">
            @yield('content')
        </div>

        {{-- Décoration pixel --}}
        <div class="text-center mt-3" style="font-family:'VT323',monospace;color:#4a3420;font-size:.85rem;letter-spacing:1px">
            ◆ ◆ ◆ ◆ ◆
        </div>
    </div>
</body>
</html>
