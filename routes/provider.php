<?php

use App\Modules\Provider\Controllers\ProviderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProviderController::class, 'all'])->name('providers');
Route::get('/{provider}', [ProviderController::class, 'show'])->name('provider');
