@extends('layouts.app')
@section('title', $intervention->title)

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('interventions.index') }}" class="text-decoration-none">Interventions</a></li>
            <li class="breadcrumb-item active">{{ $intervention->reference ?? '#'.$intervention->id }}</li>
        </ol>
    </nav>
@endsection

@section('quick-action')
    <div class="d-flex gap-2">
        @can('update', $intervention)
            <a href="{{ route('interventions.edit', $intervention) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i>Modifier
            </a>
        @endcan
        <form action="{{ route('interventions.generate-report', $intervention) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
            </button>
        </form>
    </div>
@endsection

@section('content')
<input type="hidden" id="interventionId" value="{{ $intervention->id }}">

<div class="row g-3">
    {{-- Main Info --}}
    <div class="col-lg-8">
        {{-- Header Card --}}
        <div class="mf-card mb-3">
            <div class="mf-card-body">
                <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $intervention->title }}</h4>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge-status status-{{ $intervention->status }}">{{ $intervention->status_label }}</span>
                            <span class="badge-status priority-{{ $intervention->priority }}">{{ $intervention->priority_label }}</span>
                            @if($intervention->isOverdue())
                                <span class="badge bg-danger">En retard</span>
                            @endif
                        </div>
                    </div>
                    <code class="text-muted small bg-light px-2 py-1 rounded">{{ $intervention->reference ?? '#'.$intervention->id }}</code>
                </div>

                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Client</span>
                        <a href="{{ route('clients.show', $intervention->client) }}" class="fw-semibold text-decoration-none">
                            {{ $intervention->client->company_name }}
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Technicien</span>
                        @if($intervention->technician)
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width:26px;height:26px;background:{{ $intervention->technician->color }};font-size:.7rem;">
                                    {{ strtoupper(substr($intervention->technician->name, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $intervention->technician->name }}</span>
                            </div>
                        @else
                            <span class="text-muted">Non assigné</span>
                        @endif
                    </div>
                    @if($intervention->scheduled_at)
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Date planifiée</span>
                            <strong>{{ $intervention->scheduled_at->format('d/m/Y à H:i') }}</strong>
                        </div>
                    @endif
                    @if($intervention->location)
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Lieu</span>
                            <strong>{{ $intervention->location }}</strong>
                        </div>
                    @endif
                    @if($intervention->completed_at)
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Terminé le</span>
                            <strong>{{ $intervention->completed_at->format('d/m/Y à H:i') }}</strong>
                        </div>
                    @endif
                    @if($intervention->duration_minutes)
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Durée</span>
                            <strong>{{ intdiv($intervention->duration_minutes, 60) }}h{{ $intervention->duration_minutes % 60 > 0 ? str_pad($intervention->duration_minutes % 60, 2, '0', STR_PAD_LEFT) . 'min' : '' }}</strong>
                        </div>
                    @endif
                </div>

                @if($intervention->description)
                    <div class="mt-3 pt-3 border-top">
                        <span class="text-muted small d-block mb-1">Description</span>
                        <p class="small mb-0">{{ $intervention->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Report / Compte Rendu --}}
        @can('update', $intervention)
        <div class="mf-card mb-3">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-file-text me-2"></i>Compte rendu</h6>
            </div>
            <div class="mf-card-body">
                <form action="{{ route('interventions.update', $intervention) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <textarea name="report" class="form-control" rows="5"
                                  placeholder="Décrivez les travaux effectués, observations, recommandations...">{{ old('report', $intervention->report) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Matériel utilisé</label>
                        <input type="text" name="materials_used" class="form-control form-control-sm"
                               placeholder="ex : Filtre A4, Joint 20mm, ... (séparés par des virgules)"
                               value="{{ is_array($intervention->materials_used) ? implode(', ', $intervention->materials_used) : '' }}">
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save me-1"></i>Enregistrer le compte rendu
                        </button>
                        @if($intervention->status !== 'termine')
                            <button type="submit" name="status" value="termine" class="btn btn-success btn-sm" onclick="this.form.querySelector('[name=status]') || this.closest('form').insertAdjacentHTML('beforeend','<input name=\'status\' value=\'termine\' type=\'hidden\'>')">
                                <i class="bi bi-check-circle me-1"></i>Clôturer l'intervention
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        @endcan

        {{-- Photos --}}
        <div class="mf-card mb-3">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-images me-2"></i>Photos ({{ $intervention->photos->count() }})</h6>
                @can('uploadPhotos', $intervention)
                    <div class="d-flex gap-2 align-items-center">
                        <select id="photoType" class="form-select form-select-sm" style="width:auto">
                            <option value="general">Générale</option>
                            <option value="before">Avant</option>
                            <option value="after">Après</option>
                        </select>
                        <label class="btn btn-sm btn-outline-primary mb-0">
                            <i class="bi bi-camera me-1"></i>Ajouter
                            <input type="file" id="photoInput" accept="image/*" multiple class="d-none">
                        </label>
                    </div>
                @endcan
            </div>
            <div class="mf-card-body">
                <div id="photoGrid" class="mf-photo-grid">
                    @forelse($intervention->photos as $photo)
                        <div class="mf-photo-item" id="photo-{{ $photo->id }}">
                            <img src="{{ $photo->thumbnail_url }}" alt="{{ $photo->caption }}" loading="lazy">
                            <div class="mf-photo-overlay">
                                <a href="{{ $photo->url }}" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-zoom-in"></i></a>
                                @can('uploadPhotos', $intervention)
                                    <button class="btn btn-sm btn-danger" onclick="deletePhoto({{ $photo->id }}, this)"><i class="bi bi-trash"></i></button>
                                @endcan
                            </div>
                            @if($photo->type !== 'general')
                                <div class="position-absolute top-0 start-0 m-1">
                                    <span class="badge {{ $photo->type === 'before' ? 'bg-warning' : 'bg-success' }} x-small">{{ $photo->type === 'before' ? 'Avant' : 'Après' }}</span>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center text-muted small py-4 col-span-all" style="grid-column:1/-1">
                            <i class="bi bi-images fs-3 d-block mb-2 opacity-25"></i>
                            Aucune photo. Cliquez sur "Ajouter" pour importer.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="mf-card mb-3">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-chat-left-text me-2"></i>Notes ({{ $intervention->notes->count() }})</h6>
            </div>
            <div class="mf-card-body">
                @foreach($intervention->notes as $note)
                    <div class="d-flex gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                             style="width:30px;height:30px;background:{{ $note->user?->color ?? '#6b7280' }};font-size:.75rem;">
                            {{ strtoupper(substr($note->user?->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <div class="d-flex gap-2 align-items-center mb-1">
                                <span class="small fw-semibold">{{ $note->user?->name ?? 'Système' }}</span>
                                <span class="x-small text-muted">{{ $note->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="small mb-0 bg-light rounded p-2">{{ $note->content }}</p>
                        </div>
                    </div>
                @endforeach

                @can('update', $intervention)
                <form action="{{ route('interventions.update', $intervention) }}" method="POST" class="mt-3">
                    @csrf @method('PATCH')
                    <input type="hidden" name="_add_note" value="1">
                    <div class="input-group">
                        <input type="text" name="note_content" class="form-control form-control-sm" placeholder="Ajouter une note...">
                        <button type="submit" class="btn btn-sm btn-primary">Envoyer</button>
                    </div>
                </form>
                @endcan
            </div>
        </div>
    </div>

    {{-- Sidebar Info --}}
    <div class="col-lg-4">
        {{-- Signature --}}
        <div class="mf-card mb-3">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-pen me-2"></i>Signature client</h6>
            </div>
            <div class="mf-card-body">
                @if($intervention->signature_path)
                    <img src="{{ asset('storage/'.$intervention->signature_path) }}" alt="Signature" class="img-fluid border rounded mb-2">
                    <p class="small mb-0 text-muted">Signé par : <strong>{{ $intervention->client_name_signed }}</strong></p>
                @else
                    @can('update', $intervention)
                    <canvas id="signatureCanvas" width="350" height="140" class="w-100 mb-2"></canvas>
                    <div class="mb-2">
                        <input type="text" id="signerName" class="form-control form-control-sm" placeholder="Nom du signataire">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary" onclick="signaturePad?.clear()">
                            <i class="bi bi-eraser"></i> Effacer
                        </button>
                        <button class="btn btn-sm btn-primary flex-grow-1" onclick="saveSignature()">
                            <i class="bi bi-save me-1"></i>Sauvegarder
                        </button>
                    </div>
                    @else
                        <p class="text-muted small">Pas encore signé.</p>
                    @endcan
                @endif
            </div>
        </div>

        {{-- Rapports PDF --}}
        @if($intervention->reports->count())
        <div class="mf-card mb-3">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Rapports PDF</h6>
            </div>
            <div class="mf-card-body p-0">
                @foreach($intervention->reports as $report)
                    <a href="{{ route('reports.download', $report) }}" target="_blank"
                       class="d-flex align-items-center gap-3 p-3 border-bottom text-decoration-none text-body">
                        <i class="bi bi-file-earmark-pdf text-danger fs-5"></i>
                        <div>
                            <div class="small fw-semibold">{{ $report->filename }}</div>
                            <div class="x-small text-muted">{{ $report->generated_at->format('d/m/Y H:i') }}</div>
                        </div>
                        <i class="bi bi-download ms-auto text-muted"></i>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Quick Status Change --}}
        @can('update', $intervention)
        <div class="mf-card">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0">Changer le statut</h6>
            </div>
            <div class="mf-card-body">
                <div class="d-flex flex-column gap-2">
                    @foreach(['en_attente' => ['label' => 'En attente','icon' => 'clock'],'en_cours' => ['label' => 'En cours','icon' => 'arrow-clockwise'],'termine' => ['label' => 'Terminé','icon' => 'check-circle'],'annule' => ['label' => 'Annulé','icon' => 'x-circle'],'urgent' => ['label' => 'Urgent','icon' => 'exclamation-circle']] as $val => $info)
                        <button class="btn btn-sm {{ $intervention->status === $val ? 'btn-primary' : 'btn-outline-secondary' }}"
                                {{ $intervention->status === $val ? 'disabled' : '' }}
                                onclick="updateInterventionStatus({{ $intervention->id }}, '{{ $val }}', this)">
                            <i class="bi bi-{{ $info['icon'] }} me-1"></i>{{ $info['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection

@push('scripts')
<script>
let signaturePad;
document.addEventListener('DOMContentLoaded', () => {
    signaturePad = initSignaturePad('signatureCanvas');
    initPhotoUpload('photoGrid', 'photoInput', {{ $intervention->id }});
});

async function saveSignature() {
    if (!signaturePad || signaturePad.isEmpty()) {
        showToast('La signature est vide.', 'warning');
        return;
    }
    const name = document.getElementById('signerName')?.value;
    if (!name) { showToast('Entrez le nom du signataire.', 'warning'); return; }

    const data = await fetchJSON(`/interventions/{{ $intervention->id }}/signature`, {
        method: 'POST',
        body: JSON.stringify({ signature: signaturePad.toDataURL(), client_name: name }),
    });
    if (data.success) {
        showToast('Signature enregistrée.');
        setTimeout(() => location.reload(), 800);
    }
}
</script>
@endpush
