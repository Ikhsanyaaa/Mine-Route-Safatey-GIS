<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman utama peta interaktif MineRoute Safety GIS
Route::get('/map', function () {
    return view('map');
});
