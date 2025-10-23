@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <h1 class="text-center mb-4">Bienvenue sur MonSite</h1>
    <p class="text-center">Ceci est la page d'accueil avec des articles dynamiques.</p>

    <div class="row mt-5">
        @foreach($items as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ $item->image }}" class="card-img-top" alt="{{ $item->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->title }}</h5>
                        <p class="card-text">{{ $item->description }}</p>
                        <a href="{{ $item->link }}" class="btn btn-primary">Voir plus</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
