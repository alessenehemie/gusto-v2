<?php

use Illuminate\Support\Facades\Route;

//ls pages publiques de mon site
Route::get('/', function () {
    return view('frontend.accueil');
});

Route::get('/menu', function () {
    return view('frontend.menu');
});

Route::get('/contact', function () {
    return view('frontend.contact');
});
