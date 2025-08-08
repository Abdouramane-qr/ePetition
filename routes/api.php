<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('petitions', 'App\Http\Controllers\PetitionController')->only(['index', 'show', 'store', 'update', 'destroy']);

//Route::resource('/petitions', 'App\Http\Controllers\PetitionController')->only(['index', 'show', 'store', 'update', 'destroy']);
