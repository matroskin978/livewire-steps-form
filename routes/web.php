<?php

use App\Livewire\Users\UserCreatePage;
use App\Livewire\Users\UserEditPage;
use App\Livewire\Users\UserIndexPage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', UserIndexPage::class)->name('users.index');
Route::get('/users/{user}/edit', UserEditPage::class)->name('users.edit');
Route::get('/users/create', UserCreatePage::class)->name('users.create');
