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
    Route::post('/atualizar-repetidas', [MainController::class, 'atualizar_repetidas'])->name('atualizar-repetidas');
    Route::get('/adicionar-figurinhas', [MainController::class, 'adicionar_figurinhas'])->name('adicionar-figurinhas');
    Route::post('/adicionar-figurinhas', [MainController::class, 'adicionar_figurinhas_post'])->name('adicionar-figurinhas-post');
    Route::get('/testar-figurinhas', [MainController::class, 'testar_figurinhas'])->name('testar-figurinhas');
    Route::post('/testar-figurinhas', [MainController::class, 'testar_figurinhas_post'])->name('testar-figurinhas-post');
    
    // logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

});

Route::get('/teste', [MainController::class, 'teste']);