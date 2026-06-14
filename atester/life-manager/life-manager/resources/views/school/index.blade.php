@extends('layouts.app')
@section('title', 'Suivi scolaire')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-mortarboard me-2 text-primary"></i>Suivi scolaire</h4>
        <p class="text-muted mb-0">Notes, professeurs et informations scolaires</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProfileModal">
        <i class="bi bi-plus-lg me-1"></i>Profil scolaire
    </button>
</div>

@if($profiles->isEmpty())
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-mortarboard display-4 d-block mb-3"></i>
        <p class="mb-2">Aucun profil scolaire créé</p>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProfileModal">
            Créer un profil scolaire
        </button>
    </div>
</div>
@else

{{-- Onglets enfants --}}
@if($profiles->count() > 1)
<div class="mb-4">
    <nav class="nav nav-pills gap-2">
        @foreach($profiles as $p)
        <a href="{{ route('school.index', ['child' => $p->user_id]) }}"
           class="nav-link {{ ($profile && $profile->id === $p->id) ? 'active' : 'bg-light text-dark' }}">
            {{ $p->child->name ?? 'Enfant' }}
            @if($p->school_name) <small class="ms-1 opacity-75">· {{ $p->school_name }}</small> @endif
        </a>
        @endforeach
    </nav>
</div>
@endif

@if($profile)
<div class="row g-4">
    {{-- Infos profil --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-person-badge me-2"></i>Infos scolaires</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editProfile{{ $profile->id }}Modal">
                    <i class="bi bi-pencil"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold"
                         style="width:50px;height:50px;font-size:1.2rem">
                        {{ strtoupper(substr($profile->child->name ?? 'E', 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $profile->child->name ?? 'Enfant' }}</div>
                        @if($profile->class) <div class="text-muted small">{{ $profile->class }}</div> @endif
                    </div>
                </div>
                <table class="table table-sm table-borderless mb-0">
                    @if($profile->school_name)
                    <tr>
                        <td class="text-muted small">École</td>
                        <td class="small fw-semibold">{{ $profile->school_name }}</td>
                    </tr>
                    @endif
                    @if($profile->class_teacher)
                    <tr>
                        <td class="text-muted small">Professeur principal</td>
                        <td class="small fw-semibold">{{ $profile->class_teacher }}</td>
                    </tr>
                    @endif
                </table>
                @if($profile->notes)
                <div class="mt-2 p-2 bg-light rounded small text-muted fst-italic">{{ $profile->notes }}</div>
                @endif
            </div>
        </div>

        {{-- Professeurs --}}
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-people me-2"></i>Professeurs ({{ $profile->teachers->count() }})</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="card-body p-0">
                @forelse($profile->teachers as $teacher)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div>
                        <div class="fw-semibold small">{{ $teacher->name }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $teacher->subject }}</div>
                        @if($teacher->phone || $teacher->email)
                        <div class="d-flex gap-2 mt-1">
                            @if($teacher->phone)
                            <a href="tel:{{ $teacher->phone }}" class="text-muted" style="font-size:.72rem"><i class="bi bi-telephone me-1"></i>{{ $teacher->phone }}</a>
                            @endif
                            @if($teacher->email)
                            <a href="mailto:{{ $teacher->email }}" class="text-muted" style="font-size:.72rem"><i class="bi bi-envelope me-1"></i>Email</a>
                            @endif
                        </div>
                        @endif
                    </div>
                    <form action="{{ route('school.teachers.destroy', [$profile, $teacher]) }}" method="POST" class="ms-auto" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @empty
                <div class="p-3 text-muted small text-center">Aucun professeur</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Devoirs + Notes --}}
    <div class="col-lg-8">

        {{-- Devoirs --}}
        @php
            $pendingHW = $profile->homeworks->where('is_done', false)->sortBy('due_date');
            $doneHW    = $profile->homeworks->where('is_done', true)->sortByDesc('updated_at')->take(5);
        @endphp
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Devoirs à faire
                    @if($pendingHW->count() > 0)
                        <span class="badge bg-warning text-dark ms-1">{{ $pendingHW->count() }}</span>
                    @endif
                </h6>
                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#addHomeworkModal">
                    <i class="bi bi-plus-lg me-1"></i>Ajouter
                </button>
            </div>
            <div class="card-body p-0">
                @forelse($pendingHW as $hw)
                <div class="d-flex align-items-start gap-3 p-3 border-bottom {{ $hw->due_date && $hw->due_date->isPast() ? 'bg-danger bg-opacity-5' : '' }}">
                    <form action="{{ route('school.homeworks.toggle', [$profile, $hw]) }}" method="POST" class="pt-1">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary rounded-circle p-0" style="width:26px;height:26px" title="Marquer fait">
                            <i class="bi bi-circle" style="font-size:.75rem"></i>
                        </button>
                    </form>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $hw->subject }}</span>
                            @if($hw->due_date)
                                <span class="small {{ $hw->due_date->isToday() ? 'text-warning fw-semibold' : ($hw->due_date->isPast() ? 'text-danger fw-semibold' : 'text-muted') }}">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    {{ $hw->due_date->isToday() ? 'Aujourd\'hui' : ($hw->due_date->isTomorrow() ? 'Demain' : $hw->due_date->isoFormat('ddd D MMM')) }}
                                </span>
                            @endif
                        </div>
                        <div class="mt-1 small">{{ $hw->description }}</div>
                    </div>
                    <form action="{{ route('school.homeworks.destroy', [$profile, $hw]) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger p-1"><i class="bi bi-trash" style="font-size:.8rem"></i></button>
                    </form>
                </div>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-check-all fs-2 d-block mb-1"></i>
                    <span class="small">Aucun devoir en cours — bravo !</span>
                </div>
                @endforelse

                @if($doneHW->count() > 0)
                <div class="p-2 bg-light border-top">
                    <div class="small text-muted fw-semibold mb-1 px-1">Récemment terminés</div>
                    @foreach($doneHW as $hw)
                    <div class="d-flex align-items-center gap-2 px-1 py-1">
                        <form action="{{ route('school.homeworks.toggle', [$profile, $hw]) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-success rounded-circle p-0" style="width:22px;height:22px" title="Rouvrir">
                                <i class="bi bi-check" style="font-size:.7rem"></i>
                            </button>
                        </form>
                        <span class="small text-muted text-decoration-line-through flex-grow-1 text-truncate">
                            <span class="badge bg-light text-secondary me-1" style="font-size:.65rem">{{ $hw->subject }}</span>{{ $hw->description }}
                        </span>
                        <form action="{{ route('school.homeworks.destroy', [$profile, $hw]) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm p-0 border-0 bg-transparent text-muted"><i class="bi bi-x" style="font-size:.9rem"></i></button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Notes --}}
        @php
            $trimesterLabels = ['1' => '1er trimestre', '2' => '2ème trimestre', '3' => '3ème trimestre'];
            $byTrimester = $profile->grades->groupBy('trimester')->sortKeys();
        @endphp

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Notes & Résultats</h6>
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addGradeModal">
                <i class="bi bi-plus-lg me-1"></i>Ajouter une note
            </button>
        </div>

        @forelse($byTrimester as $trimester => $grades)
        @php
            $avg = $grades->avg(fn($g) => $g->grade / $g->max_grade * 20);
            $avgClass = $avg >= 14 ? 'text-success' : ($avg >= 10 ? 'text-primary' : 'text-danger');
        @endphp
        <div class="card mb-3">
            <div class="card-header py-2 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0">{{ $trimesterLabels[$trimester] ?? 'Trimestre '.$trimester }}</h6>
                <span class="fw-bold {{ $avgClass }}">Moy. {{ number_format($avg, 1) }}/20</span>
            </div>
            <div class="card-body p-0">
                @foreach($grades->sortByDesc('date') as $grade)
                @php $pct = $grade->grade / $grade->max_grade * 100; @endphp
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $grade->subject }}
                            @if($grade->title) <span class="text-muted fw-normal">– {{ $grade->title }}</span> @endif
                        </div>
                        <div class="text-muted" style="font-size:.75rem">
                            <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($grade->date)->isoFormat('D MMM YYYY') }}
                        </div>
                        @if($grade->notes)
                        <div class="text-muted small fst-italic">{{ $grade->notes }}</div>
                        @endif
                    </div>
                    <div class="text-end">
                        <div class="fw-bold {{ $pct >= 70 ? 'text-success' : ($pct >= 50 ? 'text-primary' : 'text-danger') }}" style="font-size:1.1rem">
                            {{ $grade->grade }}<span class="text-muted fw-normal small">/{{ $grade->max_grade }}</span>
                        </div>
                        <div class="text-muted small">{{ number_format($grade->grade / $grade->max_grade * 20, 1) }}/20</div>
                    </div>
                    <form action="{{ route('school.grades.destroy', [$profile, $grade]) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="card">
            <div class="card-body text-center py-4 text-muted">
                <i class="bi bi-journal-x display-6 d-block mb-2"></i>
                Aucune note enregistrée
            </div>
        </div>
        @endforelse
    </div>
</div>
@endif

{{-- Modals edit profil --}}
@foreach($profiles as $p)
<div class="modal fade" id="editProfile{{ $p->id }}Modal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier – {{ $p->child->name ?? 'Profil' }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.profiles.store') }}" method="POST">
                @csrf
                <input type="hidden" name="user_id" value="{{ $p->user_id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">École</label>
                        <input type="text" name="school_name" class="form-control" value="{{ $p->school_name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Classe</label>
                        <input type="text" name="class" class="form-control" value="{{ $p->class }}" placeholder="Ex: CM2, 6ème A…">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Professeur principal</label>
                        <input type="text" name="class_teacher" class="form-control" value="{{ $p->class_teacher }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ $p->notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

@if($profile)
{{-- Modal ajouter devoir --}}
<div class="modal fade" id="addHomeworkModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Nouveau devoir</h6>
                <button class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.homeworks.store', $profile) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Matière <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Ex: Maths, Français…">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Devoir <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" required rows="3"
                                  placeholder="Ex: Exercices p.42, apprendre la leçon…"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Pour le</label>
                        <input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-warning btn-sm"><i class="bi bi-plus me-1"></i>Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal ajouter note --}}
<div class="modal fade" id="addGradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-journal-plus me-2"></i>Ajouter une note</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.grades.store', $profile) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Matière <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Ex: Mathématiques, Français…">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Intitulé du devoir</label>
                        <input type="text" name="title" class="form-control" placeholder="Ex: Contrôle, Dictée…">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold">Note <span class="text-danger">*</span></label>
                            <input type="number" name="grade" class="form-control" required min="0" step="0.5" placeholder="14">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Sur <span class="text-danger">*</span></label>
                            <input type="number" name="max_grade" class="form-control" required min="1" value="20">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold">Trimestre <span class="text-danger">*</span></label>
                            <select name="trimester" class="form-select" required>
                                <option value="1">T1</option>
                                <option value="2">T2</option>
                                <option value="3">T3</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes / Commentaires</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal ajouter professeur --}}
<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Ajouter un professeur</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.teachers.store', $profile) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="M. Dupont">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Matière <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" required placeholder="Mathématiques">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endif

{{-- Modal créer profil --}}
<div class="modal fade" id="addProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-mortarboard me-2"></i>Nouveau profil scolaire</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.profiles.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Enfant <span class="text-danger">*</span></label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Choisir un membre…</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">École</label>
                        <input type="text" name="school_name" class="form-control" placeholder="Nom de l'école">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Classe</label>
                        <input type="text" name="class" class="form-control" placeholder="Ex: CM2, 6ème A, Terminale…">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Professeur principal</label>
                        <input type="text" name="class_teacher" class="form-control">
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary">Créer le profil</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
