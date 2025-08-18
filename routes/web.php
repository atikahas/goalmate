<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Teams Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/teams', \App\Http\Livewire\Teams\Index::class)->name('teams.index');
    Route::get('/teams/create', \App\Http\Livewire\Teams\Create::class)->name('teams.create');
    Route::get('/teams/{team}/edit', \App\Http\Livewire\Teams\Edit::class)->name('teams.edit');
    Route::get('/teams/{team}', \App\Http\Livewire\Teams\Show::class)->name('teams.show');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
