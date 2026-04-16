<?php

use App\Http\Controllers\ArticuloController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/api/articulos',[ArticuloController::class,'index']);

Route::post('/api/articulos',[ArticuloController::class,'store']);

Route::delete('/api/articulo/{id}',[ArticuloController::class,'destroy']);
//para actualizar usamos PUT
Route::put('/api/articulos/{id}',[ArticuloController::class,'update']);