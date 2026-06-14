@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Modifier la charge</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('expenses._form', compact('expense', 'properties', 'leases'))
    </form>
</div>
@endsection