<?php

use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/suppliers');

// 一行产生 index / create / store / edit / update / destroy 的 route
Route::resource('suppliers', SupplierController::class)->except('show');
