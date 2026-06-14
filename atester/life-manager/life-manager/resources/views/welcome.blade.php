<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Life Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%); min-height: 100vh;">
    <div class="text-center">
        <div class="brand-icon mx-auto mb-3"><i class="bi bi-house-heart-fill"></i></div>
        <h2 class="text-white fw-bold mb-2">Life Manager</h2>
        <p class="text-white-50 mb-4">Gérez votre vie de famille</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('login') }}" class="btn btn-light px-4">Se connecter</a>
            <a href="{{ route('register') }}" class="btn btn-outline-light px-4">S'inscrire</a>
        </div>
    </div>
</body>
</html>
