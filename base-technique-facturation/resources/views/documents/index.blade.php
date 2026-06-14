@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Documents</h1>
  <a class="btn btn-primary" href="{{ route('documents.create') }}">Créer</a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped mb-0 align-middle">
      <thead>
      <tr>
        <th>N°</th>
        <th>Type</th>
        <th>Client</th>
        <th>Statut</th>
        <th>Date</th>
        <th class="text-end">Total</th>
        <th class="text-end">Actions</th>
      </tr>
      </thead>
      <tbody>
      @forelse($documents as $doc)
        <tr>
          <td class="fw-semibold">{{ $doc->number }}</td>
          <td>{{ $doc->type === 'quote' ? 'Devis' : 'Facture' }}</td>
          <td>{{ $doc->client?->company_name ?: $doc->client?->full_name }}</td>
          <td>
            @php
              $badge = match($doc->status) {
                'paid' => 'success',
                'sent' => 'primary',
                'cancelled' => 'secondary',
                default => 'warning'
              };
            @endphp
            <span class="badge text-bg-{{ $badge }}">{{ $doc->status }}</span>
          </td>
          <td>{{ optional($doc->issue_date)->format('d/m/Y') }}</td>
          <td class="text-end">{{ number_format($doc->total/100, 2, ',', ' ') }} €</td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('documents.show', $doc) }}">Voir</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Aucun document</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $documents->links() }}
</div>
@endsection
