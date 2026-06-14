@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nouveau bien</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('properties.store') }}">
        @include('properties._form', ['property' => null])
    </form>
</div>
@endsection