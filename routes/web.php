<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/lang-demo', function () {
    $locale = session('locale', 'en'); // Default 'en'
    App::setLocale($locale);

    return view('lang-demo');
});

Route::get('/change-lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'hi'])) {
        session(['locale' => $locale]); 
    }
    return back(); // Wapas usi page par bhej do
});

Route::get('/advanced-lang', function () {
    return view('advanced-lang');
});

Route::get('/switch-lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'hi', 'ko', 'ur'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');