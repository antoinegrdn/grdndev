@extends('layouts.app')
@section('content')<div class="card p-3"><h1 class="h3">{{ $stock->name }}</h1><p>{{ $stock->property->name }} - {{ $stock->quantity }} / min {{ $stock->min_quantity }}</p></div>@endsection
