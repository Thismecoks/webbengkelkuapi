<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/docs', function () {
    return view('docs');
})->name('api.docs');

Route::get('/api/docs', function () {
    return redirect('/docs');
});
