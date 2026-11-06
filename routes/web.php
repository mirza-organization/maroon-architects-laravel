<?php

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function (): View {
    return view('welcome');
});

Route::get('/invite/{code}', function (string $code): RedirectResponse {
    $params = ['code' => strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code))];

    if (request()->filled('i')) {
        $params['i'] = preg_replace('/[^A-Za-z0-9_-]/', '', (string) request()->query('i'));
    }

    $play = 'https://play.google.com/store/apps/details?id=com.locationtracker.family.map.phone.safety.tracking.place.locator'
        . '&referrer='
        . rawurlencode(http_build_query($params));

    return redirect()->away($play)->header('X-Robots-Tag', 'noindex');
});
