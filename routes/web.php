<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', \App\Http\Controllers\DashboardController::class)->name('dashboard');
    Route::post('bookmarks', [\App\Http\Controllers\BookmarkController::class, 'storeWeb'])->name('bookmarks.store');
    Route::post('folders', [\App\Http\Controllers\FolderController::class, 'storeWeb'])->name('folders.store');
});

require __DIR__.'/settings.php';
