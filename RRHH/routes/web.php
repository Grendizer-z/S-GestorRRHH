<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollaboratorController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/collaborator/create', [CollaboratorController::class, 'store'])->name('collaborator.create');
Route::post('/collaborator/update/{collaborator}', [CollaboratorController::class, 'update'])->name('collaborator.update');
Route::get('/collaborator/delete/{collaborator}', [CollaboratorController::class, 'destroy'])->name('collaborator.delete');
