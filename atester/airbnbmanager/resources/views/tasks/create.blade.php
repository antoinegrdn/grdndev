@extends('layouts.app')
@section('title', 'Nouvelle tache')
@section('content')
<h1 class="h3 mb-3">Nouvelle tache</h1><div class="card p-4"><form method="POST" action="{{ route('tasks.store') }}">@include('tasks._form')</form></div>
@endsection
