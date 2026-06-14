@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Modifier le bail</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('leases.update', $lease) }}">
        @method('PUT')
        @include('leases._form', compact('lease', 'properties', 'tenants'))
    </form>
</div>
@endsection