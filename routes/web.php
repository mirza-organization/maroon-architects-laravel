<?php

use App\Http\Controllers\EnquiryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing-page')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact-us', 'contact')->name('contact.us');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy.policy');

Route::post('/contact-us', [EnquiryController::class, 'store'])->middleware('throttle:5,1')->name('contact.us.store');
