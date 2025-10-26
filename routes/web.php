<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\InvitationLogController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Gestión de invitados, regalos y eventos (protegido)
Route::middleware(['auth'])->group(function () {
    Route::resource('events', EventController::class)->except(['show']);

    Route::resource('guests', GuestController::class)->except(['show']);
    Route::post('guests/{guest}/send', [GuestController::class, 'sendInvitation'])->name('guests.send');
    Route::post('guests/send-all', [GuestController::class, 'sendAll'])->name('guests.send_all');

    Route::resource('gifts', GiftController::class)->except(['show']);
    Route::post('gifts/{gift}/received', [GiftController::class, 'markReceived'])->name('gifts.mark_received');

    // Auditoría de invitaciones
    Route::get('invitations', [InvitationLogController::class, 'index'])->name('invitations.index');
    Route::post('invitations/{log}/retry', [InvitationLogController::class, 'retry'])->middleware('can:retry-invitation')->name('invitations.retry');

    // Envío de invitaciones por WhatsApp (vista de administración)
    Route::view('invitations/send', 'invitations.send')->name('invitations.send');

    // Guía de estilo UI
    Route::view('style-guide', 'style-guide')->name('style-guide');
});

// Lista pública de deseos
Route::get('/wishlist', [GiftController::class, 'publicIndex'])->name('wishlist');

require __DIR__.'/auth.php';
