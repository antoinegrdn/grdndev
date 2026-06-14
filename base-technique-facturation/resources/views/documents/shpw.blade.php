@extends('layouts.app')

@section('title', $document->number)

@section('content')
<div class="d-flex justify-content-between align-items-start gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">{{ $document->type === 'quote' ? 'Devis' : 'Facture' }} {{ $document->number }}</h1>
    <div class="text-muted">
      Client : <strong>{{ $document->client->company_name ?: $document->client->full_name }}</strong>
      · Date : {{ $document->issue_date->format('d/m/Y') }}
      @if($document->due_date) · Échéance : {{ $document->due_date->format('d/m/Y') }} @endif
    </div>
  </div>

  <div class="text-end">
    <a class="btn btn-outline-secondary" href="{{ route('documents.index') }}">Retour</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Lignes</span>
        <span class="badge text-bg-secondary">{{ $document->status }}</span>
      </div>
      <div class="table-responsive">
        <table class="table mb-0 align-middle">
          <thead>
            <tr>
              <th>Désignation</th>
              <th class="text-end">Qté</th>
              <th class="text-end">PU</th>
              <th class="text-end">TVA</th>
              <th class="text-end">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($document->lines as $l)
              <tr>
                <td>{{ $l->label }}</td>
                <td class="text-end">{{ number_format((float)$l->qty, 2, ',', ' ') }}</td>
                <td class="text-end">{{ number_format($l->unit_price/100, 2, ',', ' ') }} €</td>
                <td class="text-end">{{ number_format((float)$l->tax_rate, 2, ',', ' ') }} %</td>
                <td class="text-end">{{ number_format($l->line_total/100, 2, ',', ' ') }} €</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            @if($document->notes)
              <div class="mb-0">
                <div class="fw-semibold">Notes</div>
                <div class="text-muted">{!! nl2br(e($document->notes)) !!}</div>
              </div>
            @else
              <div class="text-muted">Aucune note.</div>
            @endif
          </div>
          <div class="col-md-6">
            <table class="table table-sm mb-0">
              <tr>
                <td class="text-end fw-semibold">Sous-total</td>
                <td class="text-end">{{ number_format($document->subtotal/100, 2, ',', ' ') }} €</td>
              </tr>
              <tr>
                <td class="text-end fw-semibold">TVA</td>
                <td class="text-end">{{ number_format($document->tax_total/100, 2, ',', ' ') }} €</td>
              </tr>
              <tr>
                <td class="text-end fw-semibold">Total TTC</td>
                <td class="text-end fw-semibold">{{ number_format($document->total/100, 2, ',', ' ') }} €</td>
              </tr>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-header fw-semibold">Actions</div>
      <div class="card-body d-grid gap-2">
        <a class="btn btn-outline-primary" href="{{ route('documents.pdf', $document) }}" target="_blank">
          Télécharger PDF
        </a>

        <form method="POST" action="{{ route('documents.send', $document) }}">
          @csrf
          <button class="btn btn-primary w-100" type="submit">Envoyer par email</button>
        </form>

        @if($document->type === 'quote')
          <form method="POST" action="{{ route('documents.convert', $document) }}">
            @csrf
            <button class="btn btn-outline-success w-100" type="submit">Convertir en facture</button>
          </form>
        @endif

        <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('Supprimer ce document ?');">
          @csrf
          @method('DELETE')
          <button class="btn btn-outline-danger w-100" type="submit">Supprimer</button>
        </form>
      </div>
    </div>

    {{-- Préparation PDP (affichage simple) --}}
    <div class="card mt-3">
      <div class="card-header fw-semibold">PDP (préparé)</div>
      <div class="card-body">
        <div class="small text-muted">
          Provider: {{ $document->pdp_provider ?? '—' }}<br>
          Statut: {{ $document->pdp_status ?? '—' }}<br>
          Envoyé à la PDP: {{ $document->sent_to_pdp_at ? $document->sent_to_pdp_at->format('d/m/Y H:i') : '—' }}
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
