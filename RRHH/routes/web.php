<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollaboratorController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/collaborator/create', [CollaboratorController::class, 'store'])->name('collaborator.create');
