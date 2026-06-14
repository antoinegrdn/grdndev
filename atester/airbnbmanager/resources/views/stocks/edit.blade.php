@extends('layouts.app')
@section('content')<h1 class="h3 mb-3">Modifier stock</h1><div class="card p-4"><form method="POST" action="{{ route('stocks.update', $stock) }}">@method('PUT')@include('stocks._form')</form></div>@endsection
