@extends('layouts.app')
@section('title', $equipment->name)

@section('page-title')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('equipements.index') }}" class="text-decoration-none">Équipements</a></li>
            <li class="breadcrumb-item active">{{ $equipment->name }}</li>
        </ol>
    </nav>
@endsection

@section('quick-action')
    <a href="{{ route('equipements.edit', $equipment) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
@endsection

@section('content')
<div class="row g-3 justify-content-center">
    <div class="col-lg-7">
        <div class="mf-card">
            <div class="mf-card-body">
                <div class="d-flex gap-3 align-items-start mb-4">
                    <div class="mf-stat-icon {{ $equipment->status === 'operational' ? 'green' : ($equipment->status === 'defective' ? 'red' : 'yellow') }}"
                         style="width:52px;height:52px;font-size:1.4rem;border-radius:12px;flex-shrink:0;">
                        <i class="{{ $equipment->type_icon }}"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">{{ $equipment->name }}</h4>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge bg-secondary-subtle text-secondary">{{ $equipment->type_label }}</span>
                            @if($equipment->isMaintenanceDue())
                                <span class="badge bg-danger">Maintenance à planifier</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    @php $items = [
                        ['icon'=>'building','label'=>'Client','value'=>$equipment->client->company_name,'link'=>route('clients.show',$equipment->client)],
                        ['icon'=>'tag','label'=>'Marque / Modèle','value'=>trim($equipment->brand.' '.$equipment->model) ?: null],
                        ['icon'=>'upc','label'=>'N° de série','value'=>$equipment->serial_number],
                        ['icon'=>'calendar-check','label'=>'Installation','value'=>$equipment->installation_date?->format('d/m/Y')],
                        ['icon'=>'shield-check','label'=>'Fin de garantie','value'=>$equipment->warranty_expires?->format('d/m/Y'),
                            'badge' => $equipment->isUnderWarranty() ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger',
                            'badge_text' => $equipment->isUnderWarranty() ? 'En garantie' : 'Expirée'],
                        ['icon'=>'tools','label'=>'Dernier entretien','value'=>$equipment->last_maintenance?->format('d/m/Y')],
                        ['icon'=>'calendar-event','label'=>'Prochain entretien','value'=>$equipment->next_maintenance?->format('d/m/Y'),
                            'badge' => $equipment->isMaintenanceDue() ? 'bg-danger-subtle text-danger' : null, 'badge_text' => 'En retard'],
                    ]; @endphp

                    @foreach($items as $item)
                        @if($item['value'] ?? null)
                            <div class="col-sm-6">
                                <div class="d-flex gap-2 align-items-start">
                                    <i class="bi bi-{{ $item['icon'] }} text-muted mt-1"></i>
                                    <div>
                                        <div class="x-small text-muted text-uppercase fw-semibold">{{ $item['label'] }}</div>
                                        @if(isset($item['link']))
                                            <a href="{{ $item['link'] }}" class="fw-semibold small text-decoration-none">{{ $item['value'] }}</a>
                                        @else
                                            <div class="small fw-semibold">{{ $item['value'] }}</div>
                                        @endif
                                        @if(isset($item['badge']) && $item['badge'])
                                            <span class="badge {{ $item['badge'] }} x-small">{{ $item['badge_text'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                @if($equipment->notes)
                    <div class="mt-3 pt-3 border-top">
                        <span class="x-small text-muted text-uppercase fw-semibold d-block mb-1">Notes</span>
                        <p class="small mb-0 text-muted">{{ $equipment->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
