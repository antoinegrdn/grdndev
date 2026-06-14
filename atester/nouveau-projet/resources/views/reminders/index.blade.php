@extends('layouts.app')
@section('title', 'Rappels')

@section('page-title')
    <i class="bi bi-bell me-2 text-primary"></i>Rappels
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="mf-card">
            <div class="mf-card-header">
                <h6 class="fw-bold mb-0">Rappels en attente</h6>
                <span class="text-muted small">{{ $reminders->total() }}</span>
            </div>
            <div class="table-responsive">
                <table class="mf-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Client / Intervention</th>
                            <th>Date rappel</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reminders as $r)
                            <tr>
                                <td class="fw-semibold small">{{ $r->title }}</td>
                                <td class="small">
                                    @if($r->client) {{ $r->client->company_name }} @endif
                                    @if($r->intervention)
                                        <div class="x-small text-muted">{{ $r->intervention->title }}</div>
                                    @endif
                                </td>
                                <td class="small {{ $r->remind_at->isPast() ? 'text-danger fw-semibold' : '' }}">
                                    {{ $r->remind_at->format('d/m/Y H:i') }}
                                    <div class="x-small text-muted">{{ $r->remind_at->diffForHumans() }}</div>
                                </td>
                                <td>
                                    @php $types = ['manual'=>['label'=>'Manuel','color'=>'bg-secondary-subtle text-secondary'],'maintenance'=>['label'=>'Maintenance','color'=>'bg-warning-subtle text-warning'],'intervention'=>['label'=>'Intervention','color'=>'bg-primary-subtle text-primary'],'contract'=>['label'=>'Contrat','color'=>'bg-info-subtle text-info']]; @endphp
                                    <span class="badge {{ ($types[$r->type] ?? $types['manual'])['color'] }} small">{{ ($types[$r->type] ?? $types['manual'])['label'] }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-ghost-secondary" onclick="dismissReminder({{ $r->id }}, this)" title="Ignorer">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                        <form action="{{ route('reminders.destroy', $r) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost-secondary text-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">
                                <div class="mf-empty">
                                    <i class="bi bi-bell-slash mf-empty-icon"></i>
                                    <h5>Aucun rappel</h5>
                                    <p class="small">Créez des rappels pour ne rien oublier.</p>
                                </div>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($reminders->hasPages())
                <div class="p-3 border-top">{{ $reminders->links() }}</div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mf-card">
            <div class="mf-card-header"><h6 class="fw-bold mb-0">Nouveau rappel</h6></div>
            <div class="mf-card-body">
                <form action="{{ route('reminders.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Titre <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="ex : Renouveler contrat" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date et heure <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="remind_at" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="send_email" name="send_email" value="1">
                            <label class="form-check-label small" for="send_email">Envoyer par email</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-bell me-1"></i>Créer le rappel
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
