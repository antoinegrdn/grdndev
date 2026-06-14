<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin site artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/admin.css') }}" rel="stylesheet">
</head>
<body class="admin-body">
<div class="container py-4">
    <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center mb-4">
        <div>
            <h1 class="h3 mb-1">Espace admin</h1>
            <p class="text-muted mb-0">Modifie le site sans toucher au code.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark">Dashboard</a>
            <a href="{{ route('admin.site.edit') }}" class="btn btn-outline-dark">Contenu global</a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-dark">Services</a>
            <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline-dark">Galerie</a>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-dark">Avis</a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-dark">FAQ</a>
            <a href="{{ route('admin.leads.index') }}" class="btn btn-outline-dark">Messages</a>
            <a href="{{ route('site.show') }}" class="btn btn-dark" target="_blank">Voir le site</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
