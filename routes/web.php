<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth routes placeholder — replace with Breeze/Jetstream as needed
Route::get('/login', function () {
    // TODO: Return your login view once authentication is set up
    return redirect('/');
})->name('login');
