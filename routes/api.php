<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TermekController;
use App\Http\Controllers\SzincronController;
Route::get('/termekek',[TermekController::class,'index'])->name('termekek');
Route::get('/termek/{termek_id}',[TermekController::class,'show']);

Route::get('/szinkron/{ido}/{uzenet}',[SzincronController::class,'index']);