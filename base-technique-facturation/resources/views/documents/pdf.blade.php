<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .row { display:flex; justify-content:space-between; }
    table { width:100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border:1px solid #ddd; padding:6px; }
    th { background:#f5f5f5; }
    .right { text-align:right; }
  </style>
</head>
<body>
  <div class="row">
    <div>
      <strong>{{ $doc->tenant->name }}</strong><br>
      {{ $doc->tenant->address_line1 }}<br>
      {{ $doc->tenant->postal_code }} {{ $doc->tenant->city }}<br>
      @if($doc->tenant->siret) SIRET: {{ $doc->tenant->siret }}<br>@endif
    </div>
    <div>
      <strong>{{ $doc->type === 'quote' ? 'DEVIS' : 'FACTURE' }}</strong><br>
      N° {{ $doc->number }}<br>
      Date: {{ $doc->issue_date->format('d/m/Y') }}<br>
      @if($doc->due_date) Échéance: {{ $doc->due_date->format('d/m/Y') }}<br>@endif
    </div>
  </div>

  <hr>

  <div>
    <strong>Client</strong><br>
    {{ $doc->client->company_name ?: $doc->client->full_name }}<br>
    {{ $doc->client->address_line1 }}<br>
    {{ $doc->client->postal_code }} {{ $doc->client->city }}<br>
  </div>

  <table>
    <thead>
      <tr>
        <th>Désignation</th>
        <th class="right">Qté</th>
        <th class="right">PU</th>
        <th class="right">TVA</th>
        <th class="right">Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($doc->lines as $l)
        <tr>
          <td>{{ $l->label }}</td>
          <td class="right">{{ number_format((float)$l->qty, 2, ',', ' ') }}</td>
          <td class="right">{{ number_format($l->unit_price/100, 2, ',', ' ') }} €</td>
          <td class="right">{{ number_format((float)$l->tax_rate, 2, ',', ' ') }} %</td>
          <td class="right">{{ number_format($l->line_total/100, 2, ',', ' ') }} €</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <table>
    <tr><td class="right"><strong>Sous-total</strong></td><td class="right">{{ number_format($doc->subtotal/100, 2, ',', ' ') }} €</td></tr>
    <tr><td class="right"><strong>TVA</strong></td><td class="right">{{ number_format($doc->tax_total/100, 2, ',', ' ') }} €</td></tr>
    <tr><td class="right"><strong>Total TTC</strong></td><td class="right"><strong>{{ number_format($doc->total/100, 2, ',', ' ') }} €</strong></td></tr>
  </table>

  @if($doc->notes)
    <p><strong>Notes :</strong><br>{!! nl2br(e($doc->notes)) !!}</p>
  @endif
</body>
</html>
