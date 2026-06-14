@forelse($reservations as $reservation)
    <div class="border-bottom py-2">
        <strong>{{ $reservation->guest_name }}</strong>
        <div class="small text-muted">{{ $reservation->property->name }} - {{ $reservation->checkin_date->format('d/m/Y') }} au {{ $reservation->checkout_date->format('d/m/Y') }}</div>
    </div>
@empty
    <p class="text-muted mb-0">Aucune reservation.</p>
@endforelse
