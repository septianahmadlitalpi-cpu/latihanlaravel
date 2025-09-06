<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return "HELLO WORD DARI LARAVEL";
});

Route::get('/NAMA', function () {
    return "NAMA SAYA AHMAD LITA SEPTIAN";
});