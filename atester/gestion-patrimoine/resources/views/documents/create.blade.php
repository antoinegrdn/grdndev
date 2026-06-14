@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nouveau document</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
        @include('documents._form', ['document' => null])
    </form>
</div>
@endsection