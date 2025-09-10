<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AlternatifManager;
use App\Livewire\PerhitunganWorkspace;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/alternatif', AlternatifManager::class)
    ->middleware(['auth', 'verified'])
    ->name('alternatif');

Route::get('/perhitungan', PerhitunganWorkspace::class)
    ->middleware(['auth', 'verified'])
    ->name('perhitungan');

require __DIR__ . '/auth.php';
