<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

include('User/api.php');
include('Company/api.php');
include('Admin/api.php');

Route::group(['middleware' => ['authUser']], function () {});
