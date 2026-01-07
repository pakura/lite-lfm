<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['api'])
    ->prefix('lite-lfm')
    ->group(function () {
        Route::get('/', \Pakura\Lfm\Http\Controllers\LiteLfmController::class . '@index')->name('lite-lfm.index');
    });
