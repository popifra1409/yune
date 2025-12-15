<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Route::post('/language/switch', function () {
    $locale = request('locale', 'en');
    session(['locale' => $locale]);
    app()->setLocale($locale);

    // Force le redirect avec la locale dans l'URL pour debug
    return redirect()->back()->with('locale_switched', $locale);
})->name('language.switch'); */

Route::post('/language/switch', function () {
    $locale = request()->json('locale', 'en');
    session(['locale' => $locale]);

    return response()->json(['success' => true])
        ->cookie('locale', $locale, 60 * 24 * 365);
})->name('language.switch');
