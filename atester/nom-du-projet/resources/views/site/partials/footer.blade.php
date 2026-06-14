<footer class="site-footer py-4">
    <div class="container d-flex flex-column flex-lg-row justify-content-between gap-2">
        <div>{{ $site->setting?->footer_text ?: $site->business_name }}</div>
        <div class="small text-muted">© {{ now()->year }} {{ $site->business_name }}</div>
    </div>
</footer>
