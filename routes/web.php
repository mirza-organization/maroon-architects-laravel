<?php

use App\Http\Controllers\EnquiryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing-page')->name('landing.page');
Route::view('/about', 'about')->name('about');
Route::view('/contact-us', 'contact')->name('contact');

// Contact enquiry form (brief v03, section 7): save + email, spam throttle.
Route::post('/contact-us', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

/** @deprecated */
Route::view('/', 'landing-page')->name('home');
