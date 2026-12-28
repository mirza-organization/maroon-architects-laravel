<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing-page')->name('landing.page');
Route::view('/', 'landing-page')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact-us', 'contact')->name('contact');
