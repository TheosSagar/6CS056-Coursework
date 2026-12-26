<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Frontend-only authentication views (backend POST handlers will be added next)
Route::view('/', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
