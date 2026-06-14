@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Créer un sinistre</h1>

<div class="card p-4">
  <form method="POST" action="{{ route('incidents.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
      <label class="form-label">Localisation *</label>
      <select class="form-select" name="location_id" required>
        <option value="">—</option>
        @foreach($locations as $loc)
          <option value="{{ $loc->id }}" @selected((int)old('location_id') === (int)$loc->id)>{{ $loc->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Zone / emplacement *</label>
      <input class="form-control" name="zone" value="{{ old('zone') }}" required placeholder="Ex: Hall d’entrée, étage 2, local technique…">
    </div>

    {{-- ✅ Observations --}}
    <div class="mb-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label mb-0">Observations</label>
        <button type="button" class="btn btn-sm btn-outline-primary" id="add-task">
          + Ajouter une observation
        </button>
      </div>

      @php
        $oldTasks = old('tasks', ['']);
        if (!is_array($oldTasks)) $oldTasks = [''];
        if (count($oldTasks) === 0) $oldTasks = [''];
      @endphp

      <div id="tasks-wrap" class="d-grid gap-2">
        @foreach($oldTasks as $i => $t)
          <div class="input-group task-row" data-index="{{ $i }}">
            <span class="input-group-text">Observation</span>
            <input
              class="form-control"
              name="tasks[]"
              value="{{ $t }}"
              placeholder="Ex: Peinture plafond, Fissure sur le mur une observation par ligne"
            >
            <button type="button" class="btn btn-outline-danger remove-task" title="Supprimer">&times;</button>
          </div>
        @endforeach
      </div>

      <div class="form-text">Les lignes vides seront ignorées.</div>
    </div>

    <div class="mb-3">
      <label class="form-label">Remarques</label>
      <textarea class="form-control" name="remarks" rows="4">{{ old('remarks') }}</textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Photos (max 6)</label>
      <input class="form-control" type="file" name="photos[]" multiple accept="image/*">
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="{{ route('incidents.index') }}">Retour</a>
      <button class="btn btn-primary">Créer</button>
    </div>
  </form>
</div>

<script>
(function(){
  const wrap = document.getElementById('tasks-wrap');
  const addBtn = document.getElementById('add-task');

  function bindRemove(btn){
    btn.addEventListener('click', () => {
      const rows = wrap.querySelectorAll('.task-row');
      const row = btn.closest('.task-row');

      // si c’est la dernière ligne, on vide juste
      if(rows.length <= 1){
        row.querySelector('input').value = '';
        return;
      }
      row.remove();
    });
  }

  // bind sur existants
  wrap.querySelectorAll('.remove-task').forEach(bindRemove);

  addBtn?.addEventListener('click', () => {
    const row = document.createElement('div');
    row.className = 'input-group task-row';
    row.innerHTML = `
      <span class="input-group-text">Observation</span>
      <input class="form-control" name="tasks[]" placeholder="Ex: ..." />
      <button type="button" class="btn btn-outline-danger remove-task" title="Supprimer">&times;</button>
    `;
    wrap.appendChild(row);
    bindRemove(row.querySelector('.remove-task'));
    row.querySelector('input').focus();
  });
})();
</script>
@endsection
