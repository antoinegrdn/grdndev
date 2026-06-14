<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport d'intervention — {{ $intervention->reference ?? $intervention->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 11px; color: #111; line-height: 1.5; }

        .header { background: #1e1b4b; color: #fff; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header-logo { font-size: 20px; font-weight: 700; letter-spacing: 1px; }
        .header-ref { font-size: 12px; opacity: .7; }

        .section { padding: 20px 30px; border-bottom: 1px solid #e5e7eb; }
        .section-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #4f46e5; margin-bottom: 12px; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        .field-label { font-size: 9px; text-transform: uppercase; font-weight: 700; color: #9ca3af; margin-bottom: 2px; }
        .field-value { font-weight: 600; }

        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .status-termine { background: #d1fae5; color: #065f46; }
        .status-en_cours { background: #dbeafe; color: #1d4ed8; }
        .status-urgent { background: #fee2e2; color: #991b1b; }
        .status-en_attente { background: #fef9c3; color: #854d0e; }
        .status-annule { background: #f3f4f6; color: #6b7280; }

        .report-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 12px; min-height: 80px; }

        .photos-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .photo-item img { width: 100%; height: 100px; object-fit: cover; border-radius: 4px; border: 1px solid #e5e7eb; }
        .photo-type { font-size: 9px; color: #6b7280; text-align: center; margin-top: 2px; }

        .signature-section { display: flex; gap: 20px; }
        .signature-box { flex: 1; border: 2px dashed #e5e7eb; border-radius: 6px; padding: 12px; min-height: 80px; text-align: center; }
        .signature-box img { max-height: 80px; max-width: 100%; }

        .footer { background: #f9fafb; padding: 12px 30px; text-align: center; color: #9ca3af; font-size: 9px; }
        .footer strong { color: #4f46e5; }

        table { width: 100%; border-collapse: collapse; }
        table th { background: #f3f4f6; padding: 6px 10px; text-align: left; font-size: 9px; text-transform: uppercase; color: #6b7280; }
        table td { padding: 6px 10px; border-bottom: 1px solid #f3f4f6; }
    </style>
</head>
<body>

{{-- Header --}}
<div class="header">
    <div>
        <div class="header-logo">
            @if($intervention->organization->logo)
                <img src="{{ storage_path('app/public/'.$intervention->organization->logo) }}" style="height:30px;">
            @else
                {{ strtoupper($intervention->organization->name) }}
            @endif
        </div>
        <div class="header-ref" style="margin-top:4px;">{{ $intervention->organization->address }} {{ $intervention->organization->city }}</div>
    </div>
    <div style="text-align:right">
        <div style="font-size:16px;font-weight:700;">RAPPORT D'INTERVENTION</div>
        <div class="header-ref">Réf. {{ $intervention->reference ?? '#'.$intervention->id }}</div>
        <div class="header-ref">Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    </div>
</div>

{{-- Status Bar --}}
<div style="background:#4f46e5;padding:6px 30px;display:flex;gap:20px;align-items:center;">
    <span class="status-badge status-{{ $intervention->status }}" style="font-size:11px;">{{ $intervention->status_label }}</span>
    @if($intervention->priority !== 'normale')
        <span style="color:#fff;font-size:10px;">Priorité : {{ $intervention->priority_label }}</span>
    @endif
</div>

{{-- Intervention Details --}}
<div class="section">
    <div class="section-title">Détails de l'intervention</div>
    <div class="grid-2" style="margin-bottom:12px;">
        <div>
            <div class="field-label">Titre</div>
            <div class="field-value" style="font-size:14px;">{{ $intervention->title }}</div>
        </div>
        <div>
            <div class="field-label">Date planifiée</div>
            <div class="field-value">{{ $intervention->scheduled_at ? $intervention->scheduled_at->format('d/m/Y à H:i') : '—' }}</div>
        </div>
        @if($intervention->started_at)
            <div>
                <div class="field-label">Démarré le</div>
                <div class="field-value">{{ $intervention->started_at->format('d/m/Y à H:i') }}</div>
            </div>
        @endif
        @if($intervention->completed_at)
            <div>
                <div class="field-label">Terminé le</div>
                <div class="field-value">{{ $intervention->completed_at->format('d/m/Y à H:i') }}</div>
            </div>
        @endif
        @if($intervention->duration_minutes)
            <div>
                <div class="field-label">Durée</div>
                <div class="field-value">{{ intdiv($intervention->duration_minutes, 60) }}h{{ str_pad($intervention->duration_minutes % 60, 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        @endif
        @if($intervention->location)
            <div>
                <div class="field-label">Lieu</div>
                <div class="field-value">{{ $intervention->location }}</div>
            </div>
        @endif
    </div>

    @if($intervention->description)
        <div>
            <div class="field-label">Description</div>
            <div class="report-box">{{ $intervention->description }}</div>
        </div>
    @endif
</div>

{{-- Client & Technician --}}
<div class="section">
    <div class="grid-2">
        <div>
            <div class="section-title">Client</div>
            <div class="field-value">{{ $intervention->client->company_name }}</div>
            @if($intervention->client->contact_name)
                <div>{{ $intervention->client->contact_name }}</div>
            @endif
            @if($intervention->client->phone)
                <div class="field-label" style="margin-top:4px;">{{ $intervention->client->phone }}</div>
            @endif
            @if($intervention->client->full_address)
                <div class="field-label">{{ $intervention->client->full_address }}</div>
            @endif
        </div>
        <div>
            <div class="section-title">Technicien</div>
            @if($intervention->technician)
                <div class="field-value">{{ $intervention->technician->name }}</div>
                @if($intervention->technician->phone)
                    <div class="field-label" style="margin-top:4px;">{{ $intervention->technician->phone }}</div>
                @endif
            @else
                <div class="field-label">Non assigné</div>
            @endif
        </div>
    </div>
</div>

{{-- Compte Rendu --}}
@if($intervention->report)
<div class="section">
    <div class="section-title">Compte rendu des travaux</div>
    <div class="report-box">{{ $intervention->report }}</div>
</div>
@endif

{{-- Materials --}}
@if($intervention->materials_used && count($intervention->materials_used))
<div class="section">
    <div class="section-title">Matériel utilisé</div>
    <table>
        <thead><tr><th>#</th><th>Article</th></tr></thead>
        <tbody>
            @foreach($intervention->materials_used as $i => $material)
                <tr><td>{{ $i + 1 }}</td><td>{{ $material }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Photos --}}
@if($intervention->photos->count())
<div class="section">
    <div class="section-title">Photos ({{ $intervention->photos->count() }})</div>
    <div class="photos-grid">
        @foreach($intervention->photos as $photo)
            <div class="photo-item">
                <img src="{{ storage_path('app/public/'.$photo->path) }}" alt="{{ $photo->caption }}">
                <div class="photo-type">{{ $photo->type === 'before' ? 'Avant' : ($photo->type === 'after' ? 'Après' : 'Général') }}{{ $photo->caption ? ' — '.$photo->caption : '' }}</div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Signature --}}
<div class="section">
    <div class="section-title">Validation client</div>
    <div class="signature-section">
        <div class="signature-box">
            @if($intervention->signature_path)
                <img src="{{ storage_path('app/public/'.$intervention->signature_path) }}" alt="Signature">
                <div style="margin-top:4px;font-size:9px;color:#6b7280;">{{ $intervention->client_name_signed }}</div>
            @else
                <div style="color:#9ca3af;padding-top:20px;font-size:10px;">Signature client</div>
            @endif
        </div>
        <div class="signature-box">
            <div style="color:#9ca3af;padding-top:20px;font-size:10px;">Cachet entreprise</div>
        </div>
    </div>
    @if($intervention->client_satisfied !== null)
        <div style="margin-top:8px;font-size:10px;">
            Satisfaction client : <strong>{{ $intervention->client_satisfied ? '✓ Satisfait' : '✗ Non satisfait' }}</strong>
        </div>
    @endif
</div>

{{-- Footer --}}
<div class="footer">
    Document généré le {{ now()->format('d/m/Y à H:i') }} par <strong>MAINTFLOW</strong> —
    {{ $intervention->organization->name }} · {{ $intervention->organization->email }}
    @if($intervention->organization->siret)
        · SIRET {{ $intervention->organization->siret }}
    @endif
</div>

</body>
</html>
