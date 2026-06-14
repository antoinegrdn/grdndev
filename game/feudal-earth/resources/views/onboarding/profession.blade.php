<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0">Choisir ta profession</h2>
        <div class="text-muted small">Choix unique : ta profession sera verrouillée pour toute la partie.</div>
    </x-slot>

    <div class="py-4">
        <div class="container">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-bold">Erreur</div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-3">
                @foreach($professions as $p)
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="fw-bold">{{ $p->name }}</div>
                                <div class="text-muted small mb-3">
                                    @if($p->key === 'woodcutter')
                                        Récolte : Bois
                                    @elseif($p->key === 'miner')
                                        Récolte : Pierre (80%) + Minerai (20% selon node)
                                    @elseif($p->key === 'hunter')
                                        Récolte : Viande + Peau
                                    @elseif($p->key === 'farmer')
                                        Récolte : Blé
                                    @endif
                                </div>

                                <form method="POST" action="{{ route('onboarding.profession.store') }}">
                                    @csrf
                                    <input type="hidden" name="profession_id" value="{{ $p->id }}">
                                    <button class="btn btn-primary w-100">
                                        Choisir {{ $p->name }}
                                    </button>
                                </form>

                                <div class="text-muted small mt-2">
                                    Action irréversible en V1.
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
