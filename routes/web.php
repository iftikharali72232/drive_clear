<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    $vehicles = config('vehicles');
    return view('home', compact('vehicles'));
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Placeholder dashboard route for master admin
Route::get('/dashboard', function () {
    return '<h1>Master Admin Dashboard</h1><form method="POST" action="'.route('logout').'">'.csrf_field().'<button type="submit">Logout</button></form>';
})->middleware('auth')->name('dashboard');
