@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nouveau locataire</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('tenants.store') }}">
        @include('tenants._form', ['tenant' => null])
    </form>
</div>
@endsection