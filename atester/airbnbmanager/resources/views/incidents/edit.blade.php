@extends('layouts.app')
@section('content')<h1 class="h3 mb-3">Modifier incident</h1><div class="card p-4"><form method="POST" action="{{ route('incidents.update', $incident) }}">@method('PUT')@include('incidents._form')</form></div>@endsection
