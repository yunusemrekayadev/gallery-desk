<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Studio\ArtworkController;
use App\Http\Controllers\Studio\ExhibitionController;
use App\Http\Controllers\Studio\SessionController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('gallery.index', ['locale' => 'tr']));
Route::pattern('locale', 'tr|en');

Route::prefix('{locale}')->middleware(SetLocale::class)->group(function (): void {
    Route::get('/', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/exhibitions/{exhibition}', [GalleryController::class, 'show'])->name('gallery.show');
    Route::get('/exhibitions/{exhibition}/artworks/{artwork}/image', [GalleryController::class, 'image'])
        ->whereNumber('artwork')->name('gallery.image');

    Route::get('/studio/login', [SessionController::class, 'create'])->name('login');
    Route::post('/studio/login', [SessionController::class, 'store'])->middleware('throttle:8,1')->name('login.store');

    Route::prefix('studio')->name('studio.')->middleware('auth')->scopeBindings()->group(function (): void {
        Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
        Route::get('/', [ExhibitionController::class, 'index'])->name('index');
        Route::get('/exhibitions/create', [ExhibitionController::class, 'create'])->name('exhibitions.create');
        Route::post('/exhibitions', [ExhibitionController::class, 'store'])->name('exhibitions.store');
        Route::get('/exhibitions/{exhibition}/edit', [ExhibitionController::class, 'edit'])->name('exhibitions.edit');
        Route::put('/exhibitions/{exhibition}', [ExhibitionController::class, 'update'])->name('exhibitions.update');
        Route::patch('/exhibitions/{exhibition}/publication', [ExhibitionController::class, 'publication'])->name('exhibitions.publication');
        Route::get('/exhibitions/{exhibition}/labels', [ExhibitionController::class, 'labels'])->name('exhibitions.labels');
        Route::get('/exhibitions/{exhibition}/artworks/create', [ArtworkController::class, 'create'])->name('artworks.create');
        Route::post('/exhibitions/{exhibition}/artworks', [ArtworkController::class, 'store'])->name('artworks.store');
        Route::get('/exhibitions/{exhibition}/artworks/{artwork}/edit', [ArtworkController::class, 'edit'])->name('artworks.edit');
        Route::put('/exhibitions/{exhibition}/artworks/{artwork}', [ArtworkController::class, 'update'])->name('artworks.update');
        Route::delete('/exhibitions/{exhibition}/artworks/{artwork}', [ArtworkController::class, 'destroy'])->name('artworks.destroy');
        Route::get('/exhibitions/{exhibition}/artworks/{artwork}/image', [ArtworkController::class, 'image'])->name('artworks.image');
    });
});
