@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Modifier le document</h1>

<div class="card form-card">
    <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('documents._form', compact('document', 'properties', 'tenants', 'leases', 'rentDues'))
    </form>
</div>
@endsection