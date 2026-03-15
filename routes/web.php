<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/callback', [DashboardController::class, 'callback']);

Route::get('/dashboard', function () {

    if (!session('hdfc_token')) {
        return redirect('/');
    }

    return view('dashboard');
})->name('dashboard');