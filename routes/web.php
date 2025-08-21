<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('LoginView/loginForm');
});

Route::get('/register', function () {
    return view('LoginView/registerForm');
});

Route::get('/login', function () {
    return view('LoginView/loginForm'); 
})->name('login');

Route::get('/profilView', [UserController::class, 'profileView']);

