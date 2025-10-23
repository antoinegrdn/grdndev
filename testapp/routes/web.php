<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']); // page d'accueil
Route::view('/about', 'about');                   // page À propos
Route::view('/contact', 'contact');               // page Contact
