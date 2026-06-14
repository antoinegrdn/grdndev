@extends('layouts.app')
@section('content')<h1 class="h3 mb-3">Modifier modele</h1><div class="card p-4"><form method="POST" action="{{ route('message-templates.update', $messageTemplate) }}">@method('PUT')@include('message_templates._form')</form></div>@endsection
