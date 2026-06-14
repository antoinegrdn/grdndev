@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nouvelle charge</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data">
        @include('expenses._form', ['expense' => null])
    </form>
</div>
@endsection