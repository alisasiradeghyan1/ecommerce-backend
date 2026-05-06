<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OutfitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SliderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::post('register', [AuthenticatedSessionController::class, 'register']);
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy']);
    Route::post('favorites', [FavoriteController::class, 'store']);
    Route::delete('favorites/{id}', [FavoriteController::class, 'delete']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('cart', [CartController::class, 'index']);
    Route::post('cart/merge', [CartController::class, 'merge']);
    Route::post('favorites/merge', [FavoriteController::class, 'merge']);
    Route::delete('cart/{id}', [CartController::class, 'delete']);
    Route::post('cart', [CartController::class, 'store']);
    Route::get('products/{id}', [ProductController::class, 'show']);
});
Route::get('related-items', [ProductController::class, 'relatedItems']);
Route::get('new-arrivals', [ProductController::class, 'newArrivals']);
Route::get('best-sellers', [ProductController::class, 'bestSellers']);
Route::get('slides', [SliderController::class, 'index']);
Route::get('products', [ProductController::class, 'index']);
Route::get('outfits', [OutfitController::class, 'index']);
Route::get('products/{id}', [ProductController::class, 'show']);
Route::get('categories', [CategoryController::class, 'index']);
Route::get('order-status', [OrderController::class, 'orderStatus']);

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/checkout', [OrderController::class, 'checkout']);
Route::post('/stripe/webhook', [OrderController::class, 'handleWebhook']);
