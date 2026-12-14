<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::redirect('dashboard', '/dierengroepen')->name('dashboard');

    Route::livewire('dierengroepen', 'pages::groups.index')->name('groups.index');
    Route::livewire('dierengroepen/toevoegen', 'pages::groups.create')->name('groups.create');
    Route::livewire('dierengroepen/{group}', 'pages::groups.show')->name('groups.show');
    Route::livewire('dierengroepen/{group}/dieren/toevoegen', 'pages::animals.create')->name('animals.create');
    Route::livewire('dieren/{animal}', 'pages::animals.show')->name('animals.show');
    Route::livewire('dieren/{animal}/aanpassen', 'pages::animals.edit')->name('animals.edit');
    Route::livewire('statistieken', 'pages::statistics.index')->name('statistics.index');
});

require __DIR__.'/settings.php';
