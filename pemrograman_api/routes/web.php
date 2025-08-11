<?php

use Illuminate\Support\Facades\Route;
#use App\Http\Controllers\GamesController;

use App\Http\Controllers\FilmViewController;

Route::get('/film', [FilmViewController::class, 'index']);


#Route::get('/digimon', function () {
    #return view('digimon');
#});




