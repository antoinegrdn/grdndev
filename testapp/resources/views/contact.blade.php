@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1 class="text-center mb-4">Contact</h1>
    <p class="text-center">Tu peux nous écrire via ce formulaire :</p>

    <form class="w-50 mx-auto mt-4">
        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="name" placeholder="Ton nom">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" class="form-control" id="email" placeholder="ton@email.com">
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="4" placeholder="Ton message..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
@endsection
