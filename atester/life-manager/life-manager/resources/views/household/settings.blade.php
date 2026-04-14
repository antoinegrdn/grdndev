@extends('layouts.app')
@section('title', 'Mon foyer')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Mon foyer</h4>
        <p class="text-muted mb-0">Gérez les membres de {{ $household->name }}</p>
    </div>
</div>

<div class="row g-4">
    {{-- Infos foyer --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header py-3"><h6 class="fw-semibold mb-0"><i class="bi bi-house me-2"></i>Informations</h6></div>
            <div class="card-body">
                <p class="mb-2"><strong>Nom :</strong> {{ $household->name }}</p>
                <p class="mb-2"><strong>Créé par :</strong> {{ $household->owner->name }}</p>
                <hr>
                <p class="fw-semibold mb-2">Code d'invitation</p>
                <div class="d-flex align-items-center gap-2">
                    <code class="bg-light rounded px-3 py-2 fs-5 fw-bold letter-spacing-2" id="invite-code">{{ $household->invite_code }}</code>
                    <button class="btn btn-sm btn-outline-secondary" onclick="copyCode()"><i class="bi bi-clipboard"></i></button>
                </div>
                <div class="form-text">Partagez ce code pour inviter des membres</div>
            </div>
        </div>
    </div>

    {{-- Membres --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-people me-2"></i>Membres ({{ $household->members->count() }})</h6>
            </div>
            <div class="card-body p-0">
                @foreach($household->members as $member)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                         style="width:40px;height:40px;background:{{ $member->pivot->color }};flex-shrink:0">
                        {{ strtoupper(substr($member->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $member->name }}</div>
                        <div class="text-muted small">{{ $member->email }}</div>
                    </div>
                    <span class="badge rounded-pill
                        @if($member->pivot->role === 'parent') bg-primary
                        @elseif($member->pivot->role === 'child') bg-success
                        @else bg-secondary @endif">
                        {{ ['parent'=>'Parent','child'=>'Enfant','guest'=>'Invité'][$member->pivot->role] ?? ucfirst($member->pivot->role) }}
                    </span>
                    @if($household->owner_id === auth()->id() && $member->id !== auth()->id())
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editModal{{ $member->id }}">
                                    <i class="bi bi-pencil me-2"></i>Modifier
                                </button>
                            </li>
                            <li>
                                <form action="{{ route('household.member.remove', $member->id) }}" method="POST" onsubmit="return confirm('Retirer ce membre ?')">
                                    @csrf @method('DELETE')
                                    <button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Retirer</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endif
                </div>

                {{-- Edit modal --}}
                @if($household->owner_id === auth()->id() && $member->id !== auth()->id())
                <div class="modal fade" id="editModal{{ $member->id }}" tabindex="-1">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header py-2"><h6 class="modal-title">Modifier {{ $member->name }}</h6>
                                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button></div>
                            <form action="{{ route('household.member.update', $member->id) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">Rôle</label>
                                        <select name="role" class="form-select form-select-sm">
                                            @foreach(['parent'=>'Parent','child'=>'Enfant','guest'=>'Invité'] as $roleVal => $roleLabel)
                                                <option value="{{ $roleVal }}" @selected($member->pivot->role === $roleVal)>{{ $roleLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-semibold small">Couleur</label>
                                        <input type="color" name="color" class="form-control form-control-color" value="{{ $member->pivot->color }}">
                                    </div>
                                </div>
                                <div class="modal-footer py-2">
                                    <button class="btn btn-primary btn-sm">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyCode() {
    navigator.clipboard.writeText(document.getElementById('invite-code').innerText);
    alert('Code copié !');
}
</script>
@endpush
@endsection
