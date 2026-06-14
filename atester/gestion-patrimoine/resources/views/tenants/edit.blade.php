@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Modifier le locataire</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('tenants.update', $tenant) }}">
        @method('PUT')
        @include('tenants._form', compact('tenant'))
    </form>
</div>
@endsection