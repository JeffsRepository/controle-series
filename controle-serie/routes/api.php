<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\EpisodesController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\SeasonsController;
use App\Http\Controllers\API\SeriesController;
use App\Http\Controllers\Api\UserFavoriteSeriesController as ApiUserFavoriteSeriesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//Só posso acessar qualquer coisa na API fazendo login pq o 'auth:sanctum' 'pede' um token para acessar as rotas:
Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource('series', SeriesController::class);

    //Avaliar series em reviews:
    Route::post('/series/{series}/to-assess', [ReviewController::class, 'toAssess']);
    Route::get('/series/{series}/all-reviews-series', [ReviewController::class, 'allReviews']);

    //Usuario favorita uma serie:
    Route::post('/series/{series}/favorites', [FavoriteController::class, 'store']);
    Route::delete('/series/{series}/favorites', [FavoriteController::class, 'destroy']);

    //Usuario ve suas series favoritas:
    Route::get('/favorites', [ApiUserFavoriteSeriesController::class, 'userFavoriteSeries']);

    //Temporadas da Serie:
    Route::get('/series/{series}/seasons', [SeasonsController::class, 'index'])->can('verTemporadas', 'series');

    //Episódios da Série:
    Route::get('/series/{series}/episodes', [EpisodesController::class, 'index'])->can('verEpisodios', 'series');
    Route::patch('/episodes/{episode}/watch', [EpisodesController::class, 'watched']);
});

//Rota administrativa:
Route::middleware(['auth:sanctum', 'isAdmin'])->group( function () {

    //Cadastro de usuários administradores:
    Route::post('/admin/users', [AdminController::class, 'adminUsers']);
});

//Cadastro de usuarios:
Route::post('/register', [RegisterController::class, 'register']);

//Login:
Route::post('/login', [LoginController::class, 'login']);