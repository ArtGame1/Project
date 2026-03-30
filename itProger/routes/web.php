<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// Маршрут для главной страницы
Route::get('/', [MainController::class, 'home']);

// Маршрут для страницы "О нас"
Route::get('/about', [MainController::class, 'about']);


Route::get('/review', [MainController::class, 'review']);
Route::get('/review/check', [MainController::class, 'review_check']);

//Route::get('/user/{id}/{name}', function ($id, $name) {
//    return 'ID: '.$id.'. Name: '.$name;
//});
