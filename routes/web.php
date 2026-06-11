<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/hakkimizda', [PageController::class, 'about'])->name('about');
Route::get('/ekosistem', [PageController::class, 'ecosystem'])->name('ecosystem');
Route::get('/iletisim', [PageController::class, 'contact'])->name('contact');
Route::get('/kariyer', [PageController::class, 'careers'])->name('careers');

Route::prefix('faaliyet')->name('sectors.')->group(function () {
    Route::get('/medya-deneyim', [PageController::class, 'media'])->name('media');
    Route::get('/teknoloji-yazilim', [PageController::class, 'tech'])->name('tech');
    Route::get('/siber-guvenlik-bilisim', [PageController::class, 'cyber'])->name('cyber');
    Route::get('/egitim-platformu', [PageController::class, 'education'])->name('education');
    Route::get('/topluluk-dijital-platformlar', [PageController::class, 'community'])->name('community');
});

Route::post('/iletisim', [ContactController::class, 'submit'])->name('contact.submit');

