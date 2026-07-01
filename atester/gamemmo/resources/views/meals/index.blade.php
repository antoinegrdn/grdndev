@extends('layouts.app')
@section('title', 'Planificateur de repas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-egg-fried me-2"></i>Planificateur de repas</h4>
        <p class="text-muted mb-0">Organisez les repas de la semaine</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Navigation semaines --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <a href="{{ route('meals.index', ['week' => $prevWeek]) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-chevron-left me-1"></i>Semaine précédente
    </a>
    <div class="text-center">
        <div class="fw-bold">Semaine du {{ $weekStart->isoFormat('D MMMM') }} au {{ $weekStart->copy()->endOfWeek(6)->isoFormat('D MMMM YYYY') }}</div>
    </div>
    <a href="{{ route('meals.index', ['week' => $nextWeek]) }}" class="btn btn-outline-secondary btn-sm">
        Semaine suivante<i class="bi bi-chevron-right ms-1"></i>
    </a>
</div>

@php
$days = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
$mealTypes = [
    'breakfast' => ['label' => 'Petit-déjeuner', 'icon' => '☕'],
    'lunch'     => ['label' => 'Déjeuner',        'icon' => '🍽️'],
    'dinner'    => ['label' => 'Dîner',            'icon' => '🌙'],
];
@endphp

{{-- Grille --}}
<div class="table-responsive">
<table class="table table-bordered align-middle" style="min-width:700px">
    <thead class="table-light">
        <tr>
            <th style="width:110px">Repas</th>
            @foreach($days as $i => $day)
            <th class="text-center small">
                <div class="fw-semibold">{{ $day }}</div>
                <div class="text-muted" style="font-size:.75rem">{{ $weekStart->copy()->addDays($i)->format('d/m') }}</div>
            </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($mealTypes as $typeKey => $typeInfo)
        <tr>
            <td class="bg-light">
                <div class="fw-semibold small">{{ $typeInfo['icon'] }} {{ $typeInfo['label'] }}</div>
            </td>
            @foreach($days as $dayIdx => $day)
            @php $key = $dayIdx . '_' . $typeKey; $slotMeals = $meals->get($key, collect()); @endphp
            <td class="p-1" style="min-height:60px;vertical-align:top">
                @foreach($slotMeals as $meal)
                <div class="d-flex align-items-start gap-1 mb-1 bg-white border rounded p-1" style="font-size:.8rem">
                    <span class="flex-grow-1">{{ $meal->title }}</span>
                    <form action="{{ route('meals.destroy', $meal) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm p-0 border-0 bg-transparent text-danger" title="Supprimer">
                            <i class="bi bi-x" style="font-size:.9rem"></i>
                        </button>
                    </form>
                </div>
                @endforeach
                <button class="btn btn-sm btn-light border-dashed w-100 py-0 add-meal-btn"
                        style="font-size:.72rem;border-style:dashed!important"
                        data-day="{{ $dayIdx }}"
                        data-type="{{ $typeKey }}"
                        data-week="{{ $weekStart->format('Y-m-d') }}">
                    <i class="bi bi-plus"></i>
                </button>
            </td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
</div>

{{-- Bouton liste de courses --}}
<div class="mt-3 d-flex gap-2">
    <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#shoppingModal">
        <i class="bi bi-cart-plus me-1"></i>Envoyer des ingrédients vers la liste de courses
    </button>
</div>

{{-- Modal ajouter repas --}}
<div class="modal fade" id="addMealModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title" id="addMealTitle">Ajouter un repas</h6>
                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('meals.store') }}" method="POST">
                @csrf
                <input type="hidden" name="week_start" id="mealWeekStart">
                <input type="hidden" name="day_of_week" id="mealDay">
                <input type="hidden" name="meal_type" id="mealType">
                <div class="modal-body">
                    <label class="form-label fw-semibold">Plat / Repas <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required placeholder="Ex: Spaghetti bolognaise">
                    <label class="form-label fw-semibold mt-2">Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Ingrédients, recette..."></textarea>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-primary btn-sm">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal envoi liste de courses --}}
@php
$weekNotes = $meals->flatten()->filter(fn($m) => !empty(trim($m->notes ?? '')))->map(fn($m) => trim($m->notes))->implode("\n");
@endphp
<div class="modal fade" id="shoppingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title"><i class="bi bi-cart-plus me-2"></i>Ajouter à la liste de courses</h6>
                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('meals.shopping') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <label class="form-label fw-semibold">Ingrédients à ajouter</label>
                    <textarea name="items" class="form-control" rows="8"
                              placeholder="Un ingrédient par ligne&#10;Ex: Tomates&#10;Pâtes&#10;Viande hachée">{{ $weekNotes }}</textarea>
                    <div class="form-text">Pré-rempli avec les notes des repas de la semaine. Chaque ligne sera ajoutée comme un article.</div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-success btn-sm"><i class="bi bi-cart-check me-1"></i>Ajouter à la liste</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const dayNames = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
const mealNames = {'breakfast': 'Petit-d\u00e9jeuner', 'lunch': 'D\u00e9jeuner', 'dinner': 'D\u00eener'};

document.querySelectorAll('.add-meal-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const day  = this.dataset.day;
        const type = this.dataset.type;
        const week = this.dataset.week;

        document.getElementById('mealDay').value       = day;
        document.getElementById('mealType').value      = type;
        document.getElementById('mealWeekStart').value = week;
        document.getElementById('addMealTitle').textContent =
            `${dayNames[day]} – ${mealNames[type]}`;

        new bootstrap.Modal(document.getElementById('addMealModal')).show();
    });
});
</script>
@endpush
