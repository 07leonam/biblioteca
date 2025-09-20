<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EmprestimoController;

Route::get('/teste', function () {
    return response()->json(['msg' => 'teste']);
});


Route::apiResource('livros', LivroController::class);
Route::apiResource('usuarios', UsuarioController::class);
Route::apiResource('emprestimos', EmprestimoController::class);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
