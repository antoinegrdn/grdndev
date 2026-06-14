@extends('layouts.app')
@section('title', 'Modifier tache')
@section('content')
<h1 class="h3 mb-3">Modifier tache</h1><div class="card p-4"><form method="POST" action="{{ route('tasks.update', $task) }}">@method('PUT')@include('tasks._form')</form></div>
@endsection
