<?php

use Illuminate\Support\Facades\Route;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

Route::get('/', function (): View {
    return view('welcome');
});

Route::get('/invite/{userId}', function (string $userId): RedirectResponse {
    return redirect()->to('https://play.google.com/store/apps/details?id=com.locationtracker.family.map.phone.safety.tracking.place.locator');
});
