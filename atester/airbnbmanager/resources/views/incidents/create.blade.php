@extends('layouts.app')
@section('content')<h1 class="h3 mb-3">Nouvel incident</h1><div class="card p-4"><form method="POST" action="{{ route('incidents.store') }}">@include('incidents._form')</form></div>@endsection
