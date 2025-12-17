<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Permissions;
use App\Livewire\Profile;
use App\Livewire\Roles;
use App\Livewire\Users\UserIndex;
use App\Livewire\Users\UserForm;
// use App\Http\Controllers\GmailController;

Route::middleware('guest')->group(function () {
    Route::get('/', Login::class);
    Route::get('/login', Login::class)->name('login');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profile', Profile::class)->name('profile');
    
    Route::get('/permissions', Permissions::class)->name('permissions');
    Route::get('/roles', Roles::class)->name('roles');
    Route::get('/users', UserIndex::class)->name('users.index');
    Route::get('/users/create', UserForm::class)->name('users.create');
    Route::get('/users/{user}/edit', UserForm::class)->name('users.edit');


    // Route::get('/gmail/connect', [GmailController::class, 'connect'])->name('gmail.connect');
    // Route::get('/gmail/callback', [GmailController::class, 'callback'])->name('gmail.callback');
});