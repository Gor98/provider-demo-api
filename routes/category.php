<?php

use App\Modules\Provider\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CategoryController::class, 'all'])->name('categories');
