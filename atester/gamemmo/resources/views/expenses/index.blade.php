@extends('layouts.app')
@section('title', 'Dépenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-cash-stack me-2"></i>Dépenses familiales</h4>
        <p class="text-muted mb-0">Suivi et équilibrage automatique</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
        <i class="bi bi-plus-lg me-1"></i>Ajouter
    </button>
</div>

{{-- Filtres mois --}}
<form class="mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-sm-4 col-md-3">
            <select name="month" class="form-select form-select-sm">
                @foreach(range(1,12) as $m)
                <option value="{{ $m }}" @selected($month == $m)>{{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-4 col-sm-3 col-md-2">
            <select name="year" class="form-select form-select-sm">
                @foreach(range(now()->year, now()->year-3) as $y)
                <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-sm btn-primary">Filtrer</button>
        </div>
    </div>
</form>

<div class="row g-4">
    {{-- Balances --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0"><i class="bi bi-balance-scale me-2"></i>Équilibrage</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="display-6 fw-bold text-primary">{{ number_format($totalMonth, 2) }}€</div>
                    <div class="text-muted small">Total du mois</div>
                </div>
                <hr>
                @foreach($balances as $balance)
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                         style="width:32px;height:32px;flex-shrink:0;background:{{ $balance['user']->pivot->color }};font-size:.8rem">
                        {{ strtoupper(substr($balance['user']->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold">{{ $balance['user']->name }}</div>
                        <div class="text-muted" style="font-size:.75rem">
                            payé {{ number_format($balance['paid'], 2) }}€ / doit {{ number_format($balance['owed'], 2) }}€
                        </div>
                    </div>
                    <span class="badge fw-bold px-2 py-1"
                          style="background:{{ $balance['balance'] >= 0 ? '#16a34a' : '#dc2626' }};color:#fff;font-size:.8rem">
                        {{ $balance['balance'] >= 0 ? '+' : '' }}{{ number_format($balance['balance'], 2) }}€
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Répartition par catégorie + budgets --}}
        <div class="card">
            <div class="card-header py-3 d-flex align-items-center">
                <h6 class="fw-semibold mb-0 flex-grow-1"><i class="bi bi-pie-chart me-2"></i>Par catégorie</h6>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#budgetModal">
                    <i class="bi bi-sliders me-1"></i>Budgets
                </button>
            </div>
            <div class="card-body p-0">
                @php
                    $byCategory = $expenses->groupBy('category');
                    $catIcons = ['courses'=>'🛒','loyer'=>'🏠','sante'=>'❤️','transport'=>'🚗','loisirs'=>'🎉','ecole'=>'📚','autre'=>'📦'];
                    $catLabels = ['courses'=>'Courses','loyer'=>'Loyer','sante'=>'Santé','transport'=>'Transport','loisirs'=>'Loisirs','ecole'=>'École','autre'=>'Autre'];
                @endphp
                @foreach($catLabels as $cat => $catLabel)
                @php
                    $spent  = $byCategory->get($cat, collect())->sum('amount');
                    $budget = $budgets->firstWhere('category', $cat)?->amount ?? 0;
                    $pct    = $budget > 0 ? min(100, round($spent / $budget * 100)) : ($totalMonth > 0 ? round($spent / $totalMonth * 100) : 0);
                    $over   = $budget > 0 && $spent > $budget;
                @endphp
                @if($spent > 0 || $budget > 0)
                <div class="d-flex align-items-center gap-2 p-3 border-bottom">
                    <span class="fs-5">{{ $catIcons[$cat] ?? '📦' }}</span>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between small">
                            <span class="fw-semibold">{{ $catLabel }}</span>
                            <span class="{{ $over ? 'text-danger fw-bold' : '' }}">
                                {{ number_format($spent, 2) }}€
                                @if($budget > 0) / {{ number_format($budget, 2) }}€ @endif
                            </span>
                        </div>
                        <div class="progress mt-1" style="height:5px">
                            <div class="progress-bar {{ $over ? 'bg-danger' : ($pct > 80 ? 'bg-warning' : 'bg-primary') }}"
                                 style="width:{{ $pct }}%"></div>
                        </div>
                        @if($over)
                        <div class="text-danger" style="font-size:.7rem">⚠️ Budget dépassé de {{ number_format($spent - $budget, 2) }}€</div>
                        @endif
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>

        {{-- Export CSV --}}
        <div class="mt-3">
            <a href="{{ route('expenses.export', ['month' => $month, 'year' => $year]) }}"
               class="btn btn-sm btn-outline-secondary w-100">
                <i class="bi bi-download me-1"></i>Exporter les dépenses en CSV
            </a>
        </div>
    </div>

    {{-- Liste dépenses --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3">
                <h6 class="fw-semibold mb-0">Dépenses du mois ({{ $expenses->count() }})</h6>
            </div>
            <div class="card-body p-0">
                @forelse($expenses as $expense)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="text-center" style="min-width:45px">
                        <div class="fw-bold text-primary">{{ $expense->date->format('d') }}</div>
                        <div class="text-muted small">{{ $expense->date->isoFormat('MMM') }}</div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $expense->title }}</div>
                        <div class="text-muted small">
                            <i class="bi bi-person me-1"></i>Payé par {{ $expense->paidBy->name }}
                            · {{ $catIcons[$expense->category] ?? '' }} {{ ucfirst($expense->category) }}
                        </div>
                        {{-- Splits --}}
                        @if($expense->splits->count() > 1)
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            @foreach($expense->splits as $split)
                            <span class="badge {{ $split->settled ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 {{ $split->settled ? 'text-success' : 'text-secondary' }}" style="font-size:.72rem">
                                {{ $split->user->name }}: {{ number_format($split->amount, 2) }}€
                                @if($split->settled) ✓ @endif
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="text-end">
                        <div class="fw-bold fs-5">{{ number_format($expense->amount, 2) }}€</div>
                        <div class="d-flex gap-1 justify-content-end mt-1">
                            @if(!$expense->splits->where('user_id', auth()->id())->first()?->settled)
                            <form action="{{ route('expenses.settle', $expense) }}" method="POST">
                                @csrf
                                <button class="btn btn-xs btn-outline-success" style="font-size:.75rem;padding:.2rem .5rem" title="Marquer remboursé">
                                    <i class="bi bi-check2"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-xs btn-outline-danger" style="font-size:.75rem;padding:.2rem .5rem">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-5 text-center text-muted">
                    <i class="bi bi-cash display-3 d-block mb-2"></i>
                    Aucune dépense ce mois
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Modal Ajouter --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-cash-stack me-2"></i>Nouvelle dépense</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('expenses.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required placeholder="Ex: Courses Carrefour">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Montant (€) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="form-control" required id="totalAmount">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Catégorie</label>
                            <select name="category" class="form-select">
                                @foreach(['courses'=>'🛒 Courses','loyer'=>'🏠 Loyer','sante'=>'❤️ Santé','transport'=>'🚗 Transport','loisirs'=>'🎉 Loisirs','ecole'=>'📚 École','autre'=>'📦 Autre'] as $v => $l)
                                <option value="{{ $v }}">{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Payé par</label>
                            <select name="paid_by" class="form-select" required>
                                @foreach($members as $member)
                                <option value="{{ $member->id }}" @selected($member->id === auth()->id())>{{ $member->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Dépense récurrente --}}
                        <div class="col-12">
                            <div class="border rounded-3 p-3 bg-light">
                                <div class="form-check mb-2">
                                    <input type="checkbox" name="is_recurring" class="form-check-input"
                                           id="isRecurring" value="1"
                                           onchange="document.getElementById('recurringOptions').style.display=this.checked?'block':'none'">
                                    <label class="form-check-label" for="isRecurring">
                                        🔁 <strong>Dépense récurrente</strong>
                                        <span class="text-muted small">— loyer, abonnement...</span>
                                    </label>
                                </div>
                                <div id="recurringOptions" style="display:none" class="row g-2 ms-2 mt-1">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Fréquence</label>
                                        <select name="recurring_frequency" class="form-select form-select-sm">
                                            <option value="monthly">Mensuelle</option>
                                            <option value="weekly">Hebdomadaire</option>
                                            <option value="yearly">Annuelle</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Jour du mois</label>
                                        <input type="number" name="recurring_day" class="form-control form-control-sm"
                                               min="1" max="31" placeholder="Ex: 1">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Date de fin</label>
                                        <input type="date" name="recurring_end_date" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Répartition</label>
                            <div class="d-flex gap-3 mb-2">
                                <div class="form-check">
                                    <input type="radio" name="split_type" value="equal" class="form-check-input" id="splitEqual" checked>
                                    <label class="form-check-label" for="splitEqual">Équitable</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" name="split_type" value="custom" class="form-check-input" id="splitCustom">
                                    <label class="form-check-label" for="splitCustom">Personnalisée</label>
                                </div>
                            </div>
                            <div id="customSplits" style="display:none">
                                @foreach($members as $member)
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="small fw-semibold" style="min-width:100px">{{ $member->name }}</span>
                                    <input type="number" name="splits[{{ $member->id }}]" step="0.01" min="0"
                                           class="form-control form-control-sm split-input" placeholder="0.00">
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Budgets --}}
<div class="modal fade" id="budgetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title"><i class="bi bi-sliders me-2"></i>Définir les budgets mensuels</h6>
                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('budgets.upsert') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @php $catLabels2 = ['courses'=>'🛒 Courses','loyer'=>'🏠 Loyer','sante'=>'❤️ Santé','transport'=>'🚗 Transport','loisirs'=>'🎉 Loisirs','ecole'=>'📚 École','autre'=>'📦 Autre']; @endphp
                    @foreach($catLabels2 as $cat => $label)
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <input type="hidden" name="budgets[{{ $loop->index }}][category]" value="{{ $cat }}">
                        <label class="small fw-semibold" style="min-width:110px">{{ $label }}</label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="budgets[{{ $loop->index }}][amount]" step="0.01" min="0"
                                   class="form-control" placeholder="0"
                                   value="{{ $budgets->firstWhere('category', $cat)?->amount ?? '' }}">
                            <span class="input-group-text">€</span>
                        </div>
                    </div>
                    @endforeach
                    <div class="form-text">Laissez 0 ou vide pour pas de limite sur cette catégorie.</div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary btn-sm">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('splitCustom')?.addEventListener('change', function() {
    document.getElementById('customSplits').style.display = 'block';
});
document.getElementById('splitEqual')?.addEventListener('change', function() {
    document.getElementById('customSplits').style.display = 'none';
});
</script>
@endpush
@endsection
