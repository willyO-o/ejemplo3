<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/prueba', function () {
    return view('welcome');
});


Auth::routes();



Route::group( ['middleware' => 'auth',], function () {

    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');

    Route::resource('productos', ProductoController::class);

    Route::resource('categorias', CategoriaController::class);

});
