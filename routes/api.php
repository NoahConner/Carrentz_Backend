<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryManagementController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    'prefix' => 'auth'
], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
});


Route::middleware(['auth:api'])->group(function () {
    Route::get('get_user_profile', [AuthController::class, 'getUserProfile']);
    Route::post('make_vendor', [AuthController::class, 'roleUpdate']);

    Route::post('create_inventory', [InventoryManagementController::class, 'createInventory']);
    Route::post('inventory-delete/{id}', [InventoryManagementController::class, 'deleteInventory']);
    Route::get('get_inventory', [InventoryManagementController::class, 'getInventory']);
    Route::post('fileUpload', [AuthController::class, 'fileUpload']);

    Route::post('create_booking', [BookingController::class, 'store']);
    Route::get('get_bookings', [BookingController::class, 'getBookings']);


    // Route::post('imageUploadBase64', [AuthController::class, 'imageUploadBase64']);

    

});

Route::get('/inventory/places', [InventoryManagementController::class, 'getPlaces']);
Route::get('/inventory', [InventoryManagementController::class, 'byLocation']);
Route::get('get_inventory_detail/{id}', [InventoryManagementController::class, 'getInventoryById']);



    
