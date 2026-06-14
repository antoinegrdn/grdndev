@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Bien</label><select class="form-select" id="property_id" name="property_id" required>@foreach($properties as $property)<option value="{{ $property->id }}" data-nightly-price="{{ $property->nightly_price ?? 0 }}" data-platform-fee-percent="{{ $property->platform_fee_percent ?? 0 }}" data-cleaning-cost="{{ $property->cleaning_cost ?? 0 }}" data-supplies-cost="{{ $property->supplies_cost ?? 0 }}" @selected(old('property_id', $reservation->property_id)==$property->id)>{{ $property->name }}</option>@endforeach</select></div>
    <div class="col-md-6"><label class="form-label">Nom du voyageur</label><input class="form-control" name="guest_name" value="{{ old('guest_name', $reservation->guest_name) }}" placeholder="Ex: Marie Dupont" required></div>
    <div class="col-md-4"><label class="form-label">Voyageurs</label><input class="form-control" name="guest_count" type="number" min="1" value="{{ old('guest_count', $reservation->guest_count ?? 1) }}" required></div>
    <div class="col-md-4"><label class="form-label">Plateforme</label><select class="form-select" name="platform">@foreach(['airbnb'=>'Airbnb','booking'=>'Booking','direct'=>'Direct'] as $key=>$label)<option value="{{ $key }}" @selected(old('platform', $reservation->platform)==$key)>{{ $label }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label">Arrivee</label><input class="form-control js-pricing" id="checkin_date" name="checkin_date" type="date" value="{{ old('checkin_date', optional($reservation->checkin_date)->format('Y-m-d')) }}" required></div>
    <div class="col-md-2"><label class="form-label">Depart</label><input class="form-control js-pricing" id="checkout_date" name="checkout_date" type="date" value="{{ old('checkout_date', optional($reservation->checkout_date)->format('Y-m-d')) }}" required></div>
    <div class="col-md-3"><label class="form-label">Surplus reservation</label><input class="form-control js-pricing" id="surplus_amount" name="surplus_amount" type="text" inputmode="decimal" value="{{ old('surplus_amount', $reservation->surplus_amount ?? 0) }}"></div>
    <div class="col-md-3"><label class="form-label">CA estime</label><input class="form-control" id="total_amount_preview" value="{{ number_format($reservation->total_amount ?? 0, 2, '.', '') }}" readonly></div>
    <div class="col-md-3"><label class="form-label">Frais estimes</label><input class="form-control" id="fees_preview" value="{{ number_format(($reservation->cleaning_fee ?? 0) + ($reservation->platform_fee ?? 0), 2, '.', '') }}" readonly></div>
    <div class="col-md-3"><label class="form-label">Net estime</label><input class="form-control" id="net_amount_preview" value="{{ number_format($reservation->net_amount ?? 0, 2, '.', '') }}" readonly></div>
    <div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="4">{{ old('notes', $reservation->notes) }}</textarea></div>
</div>
<div class="mt-4"><button class="btn btn-primary">Enregistrer</button><a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">Retour</a></div>
<script>
    function calculateReservationPreview() {
        const property = document.getElementById('property_id').selectedOptions[0];
        const checkin = new Date(document.getElementById('checkin_date').value);
        const checkout = new Date(document.getElementById('checkout_date').value);
        const nights = Math.max(1, Math.round((checkout - checkin) / 86400000) || 1);
        const nightlyPrice = parseFloat(property.dataset.nightlyPrice || 0);
        const platformPercent = parseFloat(property.dataset.platformFeePercent || 0);
        const cleaningCost = parseFloat(property.dataset.cleaningCost || 0);
        const suppliesCost = parseFloat(property.dataset.suppliesCost || 0);
        const surplus = parseFloat((document.getElementById('surplus_amount').value || '0').replace(',', '.'));
        const total = (nights * nightlyPrice) + surplus;
        const platformFee = total * (platformPercent / 100);
        const fixedFees = cleaningCost + suppliesCost;
        const fees = fixedFees + platformFee;
        const net = Math.max(0, total - fees);

        document.getElementById('total_amount_preview').value = total.toFixed(2);
        document.getElementById('fees_preview').value = fees.toFixed(2);
        document.getElementById('net_amount_preview').value = net.toFixed(2);
    }

    document.querySelectorAll('.js-pricing, #property_id').forEach((input) => {
        input.addEventListener('input', calculateReservationPreview);
        input.addEventListener('change', calculateReservationPreview);
    });
    calculateReservationPreview();
</script>
