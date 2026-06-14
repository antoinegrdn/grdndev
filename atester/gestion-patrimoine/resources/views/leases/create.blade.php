@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nouveau bail</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('leases.store') }}">
        @include('leases._form', ['lease' => null])
    </form>
</div>
@endsection