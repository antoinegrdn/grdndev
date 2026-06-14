@extends('layouts.app')
@section('title', 'Nouveau bien')
@section('content')
<h1 class="h3 mb-3">Nouveau bien</h1><div class="card p-4"><form method="POST" action="{{ route('properties.store') }}">@include('properties._form')</form></div>
@endsection
