<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankController;

Route::get('/', function () {
    return redirect()->route('read');
});

Route::get('/read', [BankController::class, 'read'])->name('read');
Route::get('/edit', [BankController::class, 'edit'])->name('edit');
Route::post('/edit', [BankController::class, 'update'])->name('update');
Route::get('/upload', [BankController::class, 'uploadForm'])->name('upload.form');
Route::post('/upload', [BankController::class, 'uploadFile'])->name('upload.file');
