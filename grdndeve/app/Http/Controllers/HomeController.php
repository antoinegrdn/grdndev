<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ici je crée la variable $items (un tableau avec 3 objets)
        $items = [
            (object)[
                'title' => 'Article 1',
                'description' => 'Ceci est la description du premier article.',
                'image' => 'https://via.placeholder.com/300x200',
                'link' => '#'
            ],
            (object)[
                'title' => 'Article 2',
                'description' => 'Description du deuxième article.',
                'image' => 'https://via.placeholder.com/300x200',
                'link' => '#'
            ],
            (object)[
                'title' => 'Article 3',
                'description' => 'Voici la description du troisième article.',
                'image' => 'https://via.placeholder.com/300x200',
                'link' => '#'
            ],
        ];

        // On envoie $items à la vue index.blade.php
        return view('index', compact('items'));
    }
}
