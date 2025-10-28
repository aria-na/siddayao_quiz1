<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;

// This new route redirects the homepage to your movies list
Route::get('/', function () {
    return redirect('/movies');
});

Route::resource('movies', MovieController::class);