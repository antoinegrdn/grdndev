@extends('layouts.app')
@section('content')<h1 class="h3 mb-3">Nouveau stock</h1><div class="card p-4"><form method="POST" action="{{ route('stocks.store') }}">@include('stocks._form')</form></div>@endsection
