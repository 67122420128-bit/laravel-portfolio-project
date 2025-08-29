<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('gg1'); 
});

Route::get('/about', function () {
    return view('gg2'); 
});

Route::get('/skills', function () {
    return view('gg3'); 
});

Route::get('/education', function () {
    return view('gg4'); 
});

Route::get('/movies', function () {
    return view('gg6'); 
});

Route::get('/foods', function () {
    return view('foods');
});

