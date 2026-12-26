<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\ReadingListController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/search', [BookController::class, 'search'])->name('books.search');
Route::get('/books/{workId}', [BookController::class, 'show'])
    ->where('workId', 'OL\d+W')
    ->name('books.show');

Route::prefix('reading-list')->name('reading-list.')->group(function (): void {
    Route::get('/', [ReadingListController::class, 'index'])->name('index');
    Route::post('/', [ReadingListController::class, 'store'])->name('store');
    Route::delete('/{item}', [ReadingListController::class, 'destroy'])->name('destroy');
});
