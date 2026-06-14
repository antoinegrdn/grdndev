<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', $tenant->name)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --brand: {{ $tenant->theme_primary ?? '#0d6efd' }};
      --brand-2: {{ $tenant->theme_secondary ?? '#0b5ed7' }};
      --bg-soft: {{ $tenant->theme_bg_soft ?? '#f6f9ff' }};
    }
    .btn-brand{ background: var(--brand); border-color: var(--brand); }
    .btn-brand:hover{ background: var(--brand-2); border-color: var(--brand-2); }
    .text-brand{ color: var(--brand); }
    .bg-soft{ background: var(--bg-soft); }
    .hero{
      background: linear-gradient(120deg, var(--bg-soft), #ffffff);
      border: 1px solid rgba(0,0,0,.05);
    }
  </style>
</head>
<body>

@include('layouts.partials.public-header')

<main>
  @if(session('success'))
    <div class="container pt-3">
      <div class="alert alert-success mb-0">{{ session('success') }}</div>
    </div>
  @endif

  @if($errors->any())
    <div class="container pt-3">
      <div class="alert alert-danger mb-0">
        <div class="fw-semibold mb-1">Erreurs :</div>
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  @yield('content')
</main>

@include('layouts.partials.public-footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
