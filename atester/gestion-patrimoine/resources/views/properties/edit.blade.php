@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Modifier le bien</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('properties.update', $property) }}">
        @method('PUT')
        @include('properties._form', compact('property'))
    </form>
</div>
@endsection