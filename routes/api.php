<?php

declare(strict_types=1);

use App\Http\Controllers\Publik\KontakPublikController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - SIMPIKAT
| Prefix: /api/v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    Route::post('/kontak/kirim', [KontakPublikController::class, 'kirim'])
        ->middleware('throttle:10,1')
        ->name('api.kontak.kirim');
});
