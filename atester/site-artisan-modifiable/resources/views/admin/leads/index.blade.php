@extends('layouts.admin')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h4 mb-3">Messages reçus</h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Nom</th>
                        <th>Contact</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $message)
                        <tr>
                            <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $message->name }}</td>
                            <td>
                                <div>{{ $message->email }}</div>
                                <div>{{ $message->phone }}</div>
                            </td>
                            <td style="min-width: 280px; white-space: pre-wrap;">{{ $message->message }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Aucun message pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $messages->links() }}
    </div>
</div>
@endsection
