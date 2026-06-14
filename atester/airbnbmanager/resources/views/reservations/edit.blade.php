@extends('layouts.app')
@section('title', 'Modifier reservation')
@section('content')
<h1 class="h3 mb-3">Modifier reservation</h1><div class="card p-4"><form method="POST" action="{{ route('reservations.update', $reservation) }}">@method('PUT')@include('reservations._form')</form></div>
@endsection
