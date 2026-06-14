@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-7">

    <div class="card p-4 mb-4">
      <h1 class="h5 mb-3">Inviter un collègue</h1>

      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('invitations.store') }}">
        @csrf
        <div class="input-group">
          <input type="email" class="form-control" name="email" placeholder="adresse@email.com" required value="{{ old('email') }}">
          <button class="btn btn-primary">Envoyer l'invitation</button>
        </div>
        <div class="form-text">Un email avec un lien valable 7 jours sera envoyé.</div>
      </form>
    </div>

    @if ($invitations->count())
    <div class="card p-4">
      <h2 class="h6 mb-3">Invitations envoyées</h2>
      <table class="table table-sm mb-0">
        <thead><tr><th>Email</th><th>Envoyée le</th><th>Statut</th></tr></thead>
        <tbody>
          @foreach ($invitations as $inv)
          <tr>
            <td>{{ $inv->email }}</td>
            <td>{{ $inv->created_at->format('d/m/Y') }}</td>
            <td>
              @if ($inv->used_at)
                <span class="badge bg-success">Acceptée</span>
              @elseif ($inv->expires_at->isPast())
                <span class="badge bg-secondary">Expirée</span>
              @else
                <span class="badge bg-warning text-dark">En attente</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif

  </div>
</div>
@endsection
