<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [FriendController::class, 'dashboard'])->name('dashboard');
    Route::post('/friend/accept/{id}', [FriendController::class, 'accept'])->name('friend.accept');
    Route::post('/friend/reject/{id}', [FriendController::class, 'reject'])->name('friend.reject');
    Route::post('/friend/unfriend/{id}', [FriendController::class, 'unfriend'])->name('friend.unfriend');
    Route::post('/friend/send/{id}', [FriendController::class, 'sendRequest'])->name('friend.send');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});



