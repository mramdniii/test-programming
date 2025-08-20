<?php

use App\Http\Controllers\DatasetController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\ProfileController;
use App\Models\Dataset;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::resource('topics', TopicController::class)->except(['show']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/datasets/data', [DatasetController::class, 'datatable'])->name('datasets.data');
    Route::resource('datasets', DatasetController::class);
});
