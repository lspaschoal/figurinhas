<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// usuários não autenticados
Route::middleware('guest')->group(function(){

    // login routes
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
    
});

Route::middleware('auth')->group(function(){
    
    Route::get('/', [MainController::class, 'home'])->name('home');
    
    // logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

});