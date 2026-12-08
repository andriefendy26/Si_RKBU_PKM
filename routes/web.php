<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/rkbu/{slug}', \App\Livewire\PublicFormRKBU::class)
    ->middleware('throttle:30,1');