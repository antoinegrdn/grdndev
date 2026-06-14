@extends('layouts.app')
@section('title', 'Modifier bien')
@section('content')
<h1 class="h3 mb-3">Modifier {{ $property->name }}</h1><div class="card p-4"><form method="POST" action="{{ route('properties.update', $property) }}">@method('PUT')@include('properties._form')</form></div>
@endsection
