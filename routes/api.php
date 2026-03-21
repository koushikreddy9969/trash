<?php

use Illuminate\Support\Facades\Route;
use Src\Http\Controllers\UserController;
use Src\Http\Controllers\OrderController;
use Src\Http\Controllers\PetrolStationController;
use Src\Http\Controllers\RiderAssignmentController;
use Src\Http\Controllers\RiderController;
use Src\Http\Controllers\RoleController;
use Src\Http\Controllers\UserRoleController;
 /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */

    Route::controller(UserController::class)->prefix('users')->group(function () {

        Route::get('/', 'index');
        Route::post('/', 'store'); 
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
    });

  /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */

    Route::controller(RoleController::class)->prefix('roles')->group(function () {

        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
    });

Route::controller(UserController::class)->prefix('auth')->group(function () {

    Route::post('/register', 'register'); 
    Route::post('/login', 'login');       
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    Route::post('/auth/logout', [UserController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | PETROL STATIONS
    |--------------------------------------------------------------------------
    */

    Route::controller(PetrolStationController::class)->prefix('petrol_station')->group(function () {

        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/nearby', 'nearby');
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | ORDERS
    |--------------------------------------------------------------------------
    */

    Route::controller(OrderController::class)->prefix('orders')->group(function () {

        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');

        Route::patch('/{id}/status', 'updateStatus');
    });

    /*
    |--------------------------------------------------------------------------
    | RIDERS
    |--------------------------------------------------------------------------
    */

    Route::controller(RiderController::class)->prefix('rider')->group(function () {

        Route::get('/available', 'available');

        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');

        Route::post('/{riderId}/orders/{orderId}/accept', 'accept');
        Route::post('/{riderId}/orders/{orderId}/pickup', 'pickup');
        Route::post('/{riderId}/orders/{orderId}/deliver', 'deliver');
    });

    /*
    |--------------------------------------------------------------------------
    | RIDER ASSIGNMENTS
    |--------------------------------------------------------------------------
    */

    Route::controller(RiderAssignmentController::class)->prefix('assignments')->group(function () {

        Route::get('/rider/{riderId}', 'index');
        Route::get('/order/{orderId}', 'showByOrder');

        Route::post('/', 'store');
        Route::post('/order/{orderId}/assign', 'assignNearest');

        Route::post('/{id}/accept', 'accept');
        Route::post('/{id}/reject', 'reject');

        Route::delete('/{id}', 'destroy');
    });

});