<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'API de Biblioteca funcionando 🚀']);
});


Route::get('/teste', function () {
    return 'Tudo funcionando!';
});