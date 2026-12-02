<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CatatanController;

Route::apiResource('catatan', CatatanController::class);
