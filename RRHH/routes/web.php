<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractExtensionsController;
use App\Http\Controllers\ContractTerminationController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/collaborator/', [CollaboratorController::class, 'index'])->name('collaborator.index');
Route::post('/collaborator/create', [CollaboratorController::class, 'store'])->name('collaborator.create');
Route::post('/collaborator/update/{collaborator}', [CollaboratorController::class, 'update'])->name('collaborator.update');
Route::get('/collaborator/delete/{collaborator}', [CollaboratorController::class, 'destroy'])->name('collaborator.delete');
Route::resource('collaborators.contracts', ContractController::class);
Route::resource('contracts.extensions', ContractExtensionsController::class);
Route::resource('contracts.termination', ContractTerminationController::class);
