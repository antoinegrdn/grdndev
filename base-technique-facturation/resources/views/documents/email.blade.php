<p>Bonjour,</p>
<p>Veuillez trouver ci-joint {{ $doc->type === 'quote' ? 'le devis' : 'la facture' }} <strong>{{ $doc->number }}</strong>.</p>
<p>Cordialement,<br>{{ $doc->tenant->name }}</p>
