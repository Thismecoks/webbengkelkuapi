<?php

use App\Http\Controllers\Api\ImageController;
use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::get('/img-opt', [ImageController::class, 'proxy'])->name('images.proxy');

Route::get('/login', function () {
    return redirect('/');
})->name('login');

Route::get('/docs', function () {
    return view('docs');
})->name('api.docs');

Route::get('/api/docs', function () {
    return redirect('/docs');
});
