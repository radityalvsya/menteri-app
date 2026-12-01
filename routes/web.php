<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenteriController;

Route::get('/', function () {
    return redirect()->route('menteris.index');
});

Route::resource('menteris', MenteriController::class);
