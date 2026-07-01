<div class="col-md-6 col-xl-4">
    <div class="card h-100 {{ $contact->is_emergency ? 'border-danger border-opacity-50' : '' }}">
        <div class="card-body">
            <div class="d-flex align-items-start gap-3">
                <div class="stat-icon rounded-circle flex-shrink-0"
                     style="width:48px;height:48px;background:{{ $contact->is_emergency ? '#fee2e2' : '#f3f4f6' }};color:{{ $contact->is_emergency ? '#dc2626' : '#374151' }};font-size:1.1rem;font-weight:700">
                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="fw-semibold">{{ $contact->name }}</span>
                        @if($contact->is_emergency)
                            <span class="badge bg-danger" style="font-size:.65rem">🚨 Urgence</span>
                        @endif
                    </div>
                    @if($contact->relationship)
                        <div class="text-muted small mb-2">{{ $contact->relationship }}</div>
                    @endif
                    <a href="tel:{{ $contact->phone }}" class="btn btn-sm btn-outline-primary me-1">
                        <i class="bi bi-telephone me-1"></i>{{ $contact->phone }}
                    </a>
                    @if($contact->email)
                        <a href="mailto:{{ $contact->email }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-envelope"></i>
                        </a>
                    @endif
                    @if($contact->address)
                        <div class="text-muted small mt-2"><i class="bi bi-geo-alt me-1"></i>{{ $contact->address }}</div>
                    @endif
                    @if($contact->notes)
                        <div class="text-muted small mt-1 fst-italic">{{ $contact->notes }}</div>
                    @endif
                </div>
                <button class="btn btn-sm btn-outline-secondary flex-shrink-0"
                        data-bs-toggle="modal" data-bs-target="#editContact{{ $contact->id }}Modal">
                    <i class="bi bi-pencil"></i>
                </button>
            </div>
        </div>
    </div>
</div>
