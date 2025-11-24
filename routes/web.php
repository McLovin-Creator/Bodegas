<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BodegaController;

Route::get('/', function () {
    return redirect()->route('bodegas.index');
});

Route::resource('bodegas', BodegaController::class);
