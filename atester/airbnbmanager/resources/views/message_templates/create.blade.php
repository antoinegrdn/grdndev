@extends('layouts.app')
@section('content')<h1 class="h3 mb-3">Nouveau modele</h1><div class="card p-4"><form method="POST" action="{{ route('message-templates.store') }}">@include('message_templates._form')</form></div>@endsection
