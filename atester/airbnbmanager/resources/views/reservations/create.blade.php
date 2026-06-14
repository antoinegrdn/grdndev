@extends('layouts.app')
@section('title', 'Nouvelle reservation')
@section('content')
<h1 class="h3 mb-3">Nouvelle reservation</h1><div class="card p-4"><form method="POST" action="{{ route('reservations.store') }}">@include('reservations._form')</form></div>
@endsection
