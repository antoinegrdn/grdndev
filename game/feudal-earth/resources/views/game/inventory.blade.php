<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Inventaire</h2>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('game.map') }}">Retour carte</a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    @if($rows->isEmpty())
                        <div class="text-muted">Inventaire vide.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Ressource</th>
                                        <th class="text-end">Quantité</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rows as $row)
                                        <tr>
                                            <td>{{ $row->resource->name }} <span class="text-muted small">({{ $row->resource->key }})</span></td>
                                            <td class="text-end">{{ $row->quantity }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
