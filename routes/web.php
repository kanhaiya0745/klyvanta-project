<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('pages.home'))->name('home');

foreach ([
    'about',
    'services',
    'strength',
    'projects',
    'contact',
    'careers',
    'csr',
] as $page) {
    Route::get('/' . $page, fn () => view('pages.' . $page))
        ->name($page);
}

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/weather/current', WeatherController::class)
    ->middleware('throttle:20,1')
    ->name('weather.current');

foreach ([
    'index' => '/',
    'about' => '/about',
    'services' => '/services',
    'strength' => '/strength',
    'projects' => '/projects',
    'contact' => '/contact',
    'careers' => '/careers',
    'csr' => '/csr',
] as $old => $new) {
    Route::redirect('/' . $old . '.html', $new, 301);
}
