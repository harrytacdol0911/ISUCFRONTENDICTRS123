<?php

use App\Http\Controllers\HarryController;
use App\Http\Controllers\LahatController;
use App\Http\Controllers\LoginrrController;
use App\Http\Controllers\MoenController;
use App\Http\Controllers\TadeoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginrmController;

Route::get('/', function () {
    return view('welcome');
});
//Route::get('/login',[LoginrmController::class, 'index'])->name('balikwelcome');
Route::get('/harry',[LahatController::class, 'harry'])->name('harry');
Route::get('/moen',[LahatController::class, 'moen'])->name('moen');
Route::get('/tadeo',[LahatController::class, 'tadeo'])->name('tadeo');

Route::get('/Tacdolgroup',[LahatController::class, 'balikwelcomet'])->name('balikwelcomet');