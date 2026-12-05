<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home', ['institution' => config('institution')]))->name('home');
Route::get('/api/v1/institution', fn () => response()->json(['data' => config('institution')]))->name('institution');
