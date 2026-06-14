<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $site->setting?->seo_title ?: $site->business_name }}</title>
    <meta name="description" content="{{ $site->setting?->seo_description }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets/site.css') }}" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $site->primary_color }};
            --secondary-color: {{ $site->secondary_color }};
            --text-color: {{ $site->text_color }};
            --bg-color: {{ $site->background_color }};
        }
    </style>
</head>
<body>
    @include('site.partials.nav')
    <main>
        @yield('content')
    </main>
    @include('site.partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
