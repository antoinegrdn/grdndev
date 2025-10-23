<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index']); // page d'accueil
Route::view('/about', 'about');                   // page À propos
Route::view('/contact', 'contact');               // page Contact
Route::view('/projet', 'projet');                 // page Projet
Route::view('/tarifs', 'tarifs');                 // Page Tarifs
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
