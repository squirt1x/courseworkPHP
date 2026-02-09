<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authfunc;
use App\Http\Controllers\RecipeController;

Route::get('/', function () {
    return view('index');
});

Route::get('/reg', function () {
    return view('register/register');
});

Route::get('/work', function () {
    return view('workspace/workspace');
});

Route::post('/reg', [Authfunc::class, 'Register']);
Route::post('/login', [Authfunc::class, 'Login']);

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/api/recipes', [RecipeController::class, 'index']);
    Route::post('/api/recipes', [RecipeController::class, 'store']);
    Route::post('/api/recipes/{id}', [RecipeController::class, 'update']);
    Route::delete('/api/recipes/{id}', [RecipeController::class, 'destroy']);
});