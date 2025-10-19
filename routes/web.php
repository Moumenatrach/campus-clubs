<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClubsController;
use App\Http\Controllers\AnnouncementController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerPage'])->name('register.page');
    Route::post('/register', [AuthController::class, 'registerAction'])->name('register.action');

    Route::get('/login', [AuthController::class, 'loginPage'])->name('login.page');
    Route::post('/login', [AuthController::class, 'loginAction'])->name('login.action');
});

Route::get('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


/*
|--------------------------------------------------------------------------
| Clubs Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Create club
    Route::get('/clubs/create', [ClubsController::class, 'createPage'])->name('clubs.createPage');
    Route::post('/clubs/create', [ClubsController::class, 'createAction'])->name('clubs.createAction');

    // Edit / Update / Delete club (only by owner)
    Route::middleware('club.owner')->group(function () {
        Route::get('/clubs/{id}/edit', [ClubsController::class, 'edit'])->name('clubs.editClub');
        Route::put('/clubs/{id}', [ClubsController::class, 'update'])->name('clubs.updateClub');
        Route::delete('/clubs/{id}', [ClubsController::class, 'destroy'])->name('clubs.deleteClub');

        // Announcements (owner only)
        Route::get('/clubs/{id}/announcements', [AnnouncementController::class, 'createPage'])->name('announcements.page');
        Route::post('/clubs/{id}/announcements', [AnnouncementController::class, 'createAction'])->name('announcements.action');
    });

    // Delete announcement (any authenticated owner of club)
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])
        ->name('announcements.destroy')
        ->middleware('auth');

    // Join / Leave club
    Route::post('/clubs/{id}/join', [ClubsController::class, 'join'])->name('clubs.join');
    Route::post('/clubs/{id}/leave', [ClubsController::class, 'leave'])->name('clubs.leave');
});


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [ClubsController::class, 'index'])->name('home');
Route::get('/clubs/{id}', [ClubsController::class, 'show'])->name('clubs.show');
