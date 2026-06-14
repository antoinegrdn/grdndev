@extends('layouts.app')

@section('content')
@php
  $statusClass = match($incident->status) {
      \App\Models\Incident::STATUS_EN_ATTENTE => 'bg-warning text-dark',
      \App\Models\Incident::STATUS_EN_COURS => 'bg-primary',
      \App\Models\Incident::STATUS_FAIT => 'bg-success',
      \App\Models\Incident::STATUS_FAIT_PAR_ENTREPRISE => 'bg-dark',
      default => 'bg-secondary',
  };
  $statusLabel = str_replace('_',' ', ucfirst($incident->status));
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <h1 class="h4 mb-1">{{ $incident->ref }}</h1>
    <div class="text-muted">
      {{ $incident->location?->name }} — {{ $incident->zone }}
    </div>
  </div>

  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="{{ route('incidents.index') }}">Retour</a>
    <a class="btn btn-outline-primary" href="{{ route('incidents.edit', $incident) }}">Modifier</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card p-3 mb-3">
      <div class="fw-semibold mb-2">Détails</div>

      <div class="mb-2">
        <span class="text-muted">Statut :</span>
        <span class="badge rounded-pill {{ $statusClass }}">{{ $statusLabel }}</span>
      </div>

      @if($incident->status === \App\Models\Incident::STATUS_FAIT_PAR_ENTREPRISE)
        <div class="mb-2">
          <span class="text-muted">Entreprise :</span>
          <span class="fw-semibold">{{ $incident->company_name }}</span>
        </div>
      @endif

      <div class="text-muted small">
        Créé le {{ $incident->created_at->format('d/m/Y H:i') }}
        par {{ $incident->creator?->name }}
      </div>

      {{-- ✅ Observations --}}
      @if($incident->tasks->count())
        <hr>
        <div class="fw-semibold mb-2">Observations</div>

        <div class="list-group">
          @foreach($incident->tasks as $task)
            @php
              $taskClass = match($task->status) {
                \App\Models\IncidentTask::STATUS_EN_ATTENTE => 'bg-warning text-dark',
                \App\Models\IncidentTask::STATUS_EN_COURS => 'bg-primary',
                \App\Models\IncidentTask::STATUS_FAIT => 'bg-success',
                \App\Models\IncidentTask::STATUS_FAIT_PAR_ENTREPRISE => 'bg-dark',
                default => 'bg-secondary',
              };
              $taskLabel = str_replace('_',' ', ucfirst($task->status));
            @endphp

            <div class="list-group-item">
              <div class="d-flex flex-column gap-2">
                <div class="d-flex justify-content-between align-items-start gap-2">
                  <div class="w-100">
                    <div class="fw-semibold">{{ $task->text }}</div>
                    <div class="mt-1">
                      <span class="badge rounded-pill {{ $taskClass }}">{{ $taskLabel }}</span>

                      @if($task->status === \App\Models\IncidentTask::STATUS_FAIT_PAR_ENTREPRISE && $task->company_name)
                        <span class="text-muted ms-2">
                          Entreprise : <strong>{{ $task->company_name }}</strong>
                        </span>
                      @endif
                    </div>
                  </div>
                </div>

                {{-- ✅ Changer le statut d'une observation (maintenance/admin) --}}
                @if(auth()->user()->isMaintenance())
                  <form method="POST" action="{{ route('incidents.tasks.status', [$incident, $task]) }}" class="row g-2 align-items-end">
                    @csrf
                    @method('PATCH')

                    <div class="col-12 col-md-6">
                      <label class="form-label small mb-1">Statut observation</label>
                      <select class="form-select form-select-sm taskStatusSelect" name="status" data-task="{{ $task->id }}">
                        <option value="en_attente" @selected($task->status==='en_attente')>En attente</option>
                        <option value="en_cours" @selected($task->status==='en_cours')>En cours</option>
                        <option value="fait" @selected($task->status==='fait')>Fait</option>
                        <option value="fait_par_entreprise" @selected($task->status==='fait_par_entreprise')>Fait par entreprise</option>
                      </select>
                    </div>

                    <div class="col-12 col-md-6 taskCompanyWrap" data-task="{{ $task->id }}" style="{{ $task->status==='fait_par_entreprise' ? '' : 'display:none;' }}">
                      <label class="form-label small mb-1">Entreprise *</label>
                      <input class="form-control form-control-sm"
                             name="company_name"
                             value="{{ old('company_name', $task->company_name) }}"
                             placeholder="Nom de l'entreprise">
                    </div>

                    <div class="col-12">
                      <button class="btn btn-sm btn-primary">Mettre à jour l’observation</button>
                    </div>
                  </form>
                @endif
              </div>
            </div>
          @endforeach
        </div>

        <script>
          (function(){
            // Toggle entreprise par observation
            document.querySelectorAll('.taskStatusSelect').forEach((sel) => {
              const taskId = sel.getAttribute('data-task');
              const wrap = document.querySelector('.taskCompanyWrap[data-task="'+taskId+'"]');

              function toggle(){
                if (!wrap) return;
                wrap.style.display = (sel.value === 'fait_par_entreprise') ? '' : 'none';
              }

              sel.addEventListener('change', toggle);
              toggle();
            });
          })();
        </script>
      @endif

      @if($incident->remarks)
        <hr>
        <div class="fw-semibold mb-1">Remarques</div>
        <div style="white-space:pre-wrap">{{ $incident->remarks }}</div>
      @endif
    </div>

    <div class="card p-3">
      <div class="fw-semibold mb-2">Photos</div>
      @if($incident->photos->isEmpty())
        <div class="text-muted">Aucune photo.</div>
      @else
        <div class="row g-2">
          @foreach($incident->photos as $p)
            <div class="col-6 col-md-4">
              <a href="{{ asset('storage/'.$p->path) }}" target="_blank" rel="noopener">
                <img class="img-fluid rounded border" src="{{ asset('storage/'.$p->path) }}" alt="photo">
              </a>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card p-3">
      <div class="fw-semibold mb-2">Changer le statut du sinistre</div>

      @if(auth()->user()->isMaintenance())
        <div class="alert alert-light border small mb-3">
          Conseil : fais plutôt évoluer les <strong>observations</strong>.
          Quand toutes les observations sont <strong>fait</strong> ou <strong>fait par entreprise</strong>,
          le sinistre passe automatiquement en <strong>fait</strong>.
        </div>

        <form method="POST" action="{{ route('incidents.status', $incident) }}">
          @csrf
          @method('PATCH')

          <div class="mb-2">
            <label class="form-label">Statut</label>

            {{-- ✅ On laisse possible en_attente/en_cours, mais "fait" est normalement automatique --}}
            <select class="form-select" name="status" id="statusSelect">
              <option value="en_attente" @selected($incident->status==='en_attente')>En attente</option>
              <option value="en_cours" @selected($incident->status==='en_cours')>En cours</option>
              <option value="fait" @selected($incident->status==='fait')>Fait</option>
              <option value="fait_par_entreprise" @selected($incident->status==='fait_par_entreprise')>Fait par entreprise</option>
            </select>

            <div class="mt-2">
              <span id="statusBadge" class="badge rounded-pill {{ $statusClass }}">{{ $statusLabel }}</span>
            </div>
          </div>

          <div class="mb-2" id="companyWrap" style="display:none;">
            <label class="form-label">Nom de l'entreprise *</label>
            <input class="form-control" name="company_name" value="{{ old('company_name', $incident->company_name) }}">
            @error('company_name')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <button class="btn btn-primary">Mettre à jour</button>
        </form>

        <script>
          (function(){
            const sel   = document.getElementById('statusSelect');
            const wrap  = document.getElementById('companyWrap');
            const badge = document.getElementById('statusBadge');

            const map = {
              en_attente: { cls: 'bg-warning text-dark', label: 'En attente' },
              en_cours: { cls: 'bg-primary', label: 'En cours' },
              fait: { cls: 'bg-success', label: 'Fait' },
              fait_par_entreprise: { cls: 'bg-dark', label: 'Fait par entreprise' },
            };

            function apply(){
              const v = sel.value;

              wrap.style.display = (v === 'fait_par_entreprise') ? 'block' : 'none';

              if(map[v]){
                badge.className = 'badge rounded-pill ' + map[v].cls;
                badge.textContent = map[v].label;
              } else {
                badge.className = 'badge rounded-pill bg-secondary';
                badge.textContent = v;
              }
            }

            sel.addEventListener('change', apply);
            apply();
          })();
        </script>
      @else
        <div class="text-muted">Vous n’avez pas la permission de changer le statut.</div>
      @endif
    </div>
  </div>
</div>
@endsection
