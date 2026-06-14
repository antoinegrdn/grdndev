@extends('layouts.app')

@section('title', 'Créer un document')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Créer un devis / une facture</h1>
  <a class="btn btn-outline-secondary" href="{{ route('documents.index') }}">Retour</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('documents.store') }}">
      @csrf

      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Type</label>
          <select name="type" class="form-select" required>
            <option value="quote" {{ old('type')==='quote' ? 'selected' : '' }}>Devis</option>
            <option value="invoice" {{ old('type')==='invoice' ? 'selected' : '' }}>Facture</option>
          </select>
        </div>

        <div class="col-md-5">
          <label class="form-label">Client</label>
          <select name="client_id" class="form-select" required>
            <option value="">-- Choisir --</option>
            @foreach($clients as $c)
              <option value="{{ $c->id }}" {{ (string)old('client_id')===(string)$c->id ? 'selected' : '' }}>
                {{ $c->company_name ?: $c->full_name }}
              </option>
            @endforeach
          </select>
          <div class="form-text">
            Pas de client ? <a href="{{ route('clients.create') }}">Créer un client</a>
          </div>
        </div>

        <div class="col-md-2">
          <label class="form-label">Date</label>
          <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', now()->toDateString()) }}" required>
        </div>

        <div class="col-md-2">
          <label class="form-label">Échéance</label>
          <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
        </div>

        <div class="col-12">
          <label class="form-label">Notes</label>
          <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>
      </div>

      <hr class="my-4">

      <div class="d-flex justify-content-between align-items-center mb-2">
        <h2 class="h5 mb-0">Lignes</h2>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addLine">Ajouter une ligne</button>
      </div>

      <div class="table-responsive">
        <table class="table align-middle" id="linesTable">
          <thead>
            <tr>
              <th>Désignation</th>
              <th style="width:120px">Qté</th>
              <th style="width:160px">PU (€)</th>
              <th style="width:120px">TVA (%)</th>
              <th style="width:60px"></th>
            </tr>
          </thead>
          <tbody>
            {{-- On met 1 ligne par défaut --}}
            <tr>
              <td>
                <input name="lines[0][label]" class="form-control" placeholder="Ex: Main d'oeuvre" required>
              </td>
              <td>
                <input name="lines[0][qty]" type="number" step="0.01" min="0.01" class="form-control" value="1" required>
              </td>
              <td>
                <input name="lines[0][unit_price_eur]" type="number" step="0.01" min="0" class="form-control" placeholder="80.00" required>
              </td>
              <td>
                <input name="lines[0][tax_rate]" type="number" step="0.01" min="0" max="100" class="form-control" value="20" required>
              </td>
              <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger removeLine" disabled>&times;</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-end mt-3">
        <button class="btn btn-primary" type="submit">Créer</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
  const tbody = document.querySelector('#linesTable tbody');
  const addBtn = document.getElementById('addLine');

  function renumber() {
    const rows = tbody.querySelectorAll('tr');
    rows.forEach((tr, idx) => {
      tr.querySelectorAll('input').forEach(input => {
        input.name = input.name.replace(/lines\[\d+\]/, 'lines[' + idx + ']');
      });
      const remove = tr.querySelector('.removeLine');
      remove.disabled = rows.length === 1;
    });
  }

  addBtn.addEventListener('click', () => {
    const idx = tbody.querySelectorAll('tr').length;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><input name="lines[${idx}][label]" class="form-control" placeholder="Ex: Déplacement" required></td>
      <td><input name="lines[${idx}][qty]" type="number" step="0.01" min="0.01" class="form-control" value="1" required></td>
      <td><input name="lines[${idx}][unit_price_eur]" type="number" step="0.01" min="0" class="form-control" placeholder="50.00" required></td>
      <td><input name="lines[${idx}][tax_rate]" type="number" step="0.01" min="0" max="100" class="form-control" value="20" required></td>
      <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger removeLine">&times;</button></td>
    `;
    tbody.appendChild(tr);
    renumber();
  });

  tbody.addEventListener('click', (e) => {
    if (!e.target.classList.contains('removeLine')) return;
    const rows = tbody.querySelectorAll('tr');
    if (rows.length <= 1) return;
    e.target.closest('tr').remove();
    renumber();
  });
})();
</script>
@endpush
