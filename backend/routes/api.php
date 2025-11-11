<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\BrandController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\SizeController;
use App\Http\Controllers\admin\ShippingController;
use App\Http\Controllers\admin\TempImageController;
use App\Http\Controllers\front\AccountController;
use App\Http\Controllers\front\OrderController;
use App\Http\Controllers\front\ShippingController as FrontShippingController;
use App\Http\Controllers\admin\OrderController as AdminOrderController;;
use App\Http\Controllers\front\ProductController as FrontProductController;
use App\Http\Middleware\CheakAdmin;

Route::post('/admin/login', [AuthController::class, 'authenticate']);

Route::group(['middleware' => 'auth:sanctum'], function() {
    // Front routes
    Route::get('products', [FrontProductController::class , 'getProducts']);
    Route::get('products/{id}', [FrontProductController::class , 'getProduct']);
    Route::get('get-latest-products', [FrontProductController::class , 'lastesProduct']);
    Route::get('get-featured-products', [FrontProductController::class , 'featedProduct']);
    Route::get('get-categories', [FrontProductController::class , 'getCategories']);
    Route::get('get-brands', [FrontProductController::class , 'getBrands']);
    Route::get('get-shipping-front', [FrontShippingController::class , 'getAmountShipping']);
    Route::post('/register', [AccountController::class, 'register']);
    Route::post('/login', [AccountController::class, 'authenticate']);

    // Account & order
    Route::post('save-order', [OrderController::class, 'saveOrder']);
    Route::get('get-order-details/{id}', [AccountController::class, 'getOrderDetails']);
    Route::get('get-orders', [AccountController::class, 'getOrders']);
    Route::post('update-profile', [AccountController::class, 'updateProfile']);
    Route::get('get-profile-account', [AccountController::class, 'getAccountDetails']);
    Route::post('create-payment-intent', [OrderController::class, 'createPaymentIntent']);
    

    // Admin resources
    Route::resource('categories', CategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
    Route::resource('sizes', SizeController::class);
    Route::post('temp-images', [TempImageController::class , 'store']);  
    Route::post('save-product-image', [ProductController::class , 'saveProductImage']);
    Route::post('change-product-default-image', [ProductController::class , 'changeDefaultProductImage']);

    // Orders
    Route::get('orders' , [AdminOrderController::class , 'index']);
    Route::get('order-details/{id}' , [AdminOrderController::class , 'details']);
    Route::post('update-order/{id}' , [AdminOrderController::class , 'updateOrder']);

    // Shipping
    Route::get('get-shipping', [ShippingController::class , 'getShipping']);
    Route::post('save-shipping', [ShippingController::class , 'updateShipping']);

    // Delete product image
    Route::delete('delete-product-image/{id}', [ProductController::class , 'deleteProductImage']);
});
