<?php

use App\Http\Controllers\CardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CardController::class, 'index'])->name('card.index');

Route::get('/hello', function () {
    return 'Hello , Pongsakorn!! ';
});

Route::get('/card/{to}/{from}/{wish}', [CardController::class, 'show'])->name('card.show');
