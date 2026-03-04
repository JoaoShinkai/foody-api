<?php

use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;

Route::prefix('/company')->group(function () {
    Route::group(['middleware' => ['adminAuth']], function () {
        Route::post('/', [CompanyController::class, 'create']);
    });

    Route::post('/login', [CompanyController::class, 'login']);
});
