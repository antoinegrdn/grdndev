<footer class="border-top bg-white mt-5">
  <div class="container py-4">
    <div class="row g-3 align-items-center">
      <div class="col-md-6">
        <div class="fw-semibold">{{ $tenant->name }}</div>
        <div class="text-muted small">
          {{ $tenant->address_line1 ?? '' }} {{ $tenant->postal_code ?? '' }} {{ $tenant->city ?? '' }}
        </div>
        <div class="text-muted small">
          @if($tenant->phone) Tél : {{ $tenant->phone }} @endif
          @if($tenant->email) · Email : {{ $tenant->email }} @endif
        </div>
      </div>
      <div class="col-md-6 text-md-end">
        <div class="small text-muted">
          © {{ date('Y') }} {{ $tenant->name }} · Tous droits réservés
        </div>
      </div>
    </div>
  </div>
</footer>
