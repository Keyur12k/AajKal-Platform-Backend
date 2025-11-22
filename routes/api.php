<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProductController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('password/forgot', [AuthController::class, 'sendResetLink']);
Route::post('password/reset', [AuthController::class, 'resetPassword']);

Route::post('/register-user', [AuthController::class, 'storeUser']);
Route::get('/category-list', [CategoryController::class, 'getCategories']);

Route::get('/category/{id}/products', [ProductController::class, 'getByCategoryId']);
Route::get('/products-list', [ProductController::class, 'getProductList']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::post('/contact_us', [ContactUsController::class, 'store']);

Route::post('/job-applications', [CareerController::class, 'storeData']);

// event routes
Route::get('/events', [EventController::class, 'getEventList']);

//blog routes
 Route::get('/blog-list', [BlogController::class, 'index']);

// Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // category routes
    Route::post('/store-update-category', [CategoryController::class, 'storAndUpdate']);
    Route::delete('/delete-categoty/{id}', [CategoryController::class, 'deleteCategory']);

    // product routes
    Route::post('/products', [ProductController::class, 'storeOrUpdate']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);

    // contacts Us routes
    Route::get('/contact_us/list', [ContactUsController::class, 'index']);

    // Carrer rotes 
    Route::get('/job-applications-list', [CareerController::class, 'getApplicationList']);

    // Event routes
    Route::post('/events/store-update', [EventController::class, 'eventStoreOrUpdate']);
    Route::get('/events/{id}', [EventController::class, 'eventShow']);
    Route::delete('/events/{id}', [EventController::class, 'eventDelete']);

    // Blog routes
    Route::post('/blog/store', [BlogController::class, 'storeOrUpdate']);
    Route::delete('/blog/{id}', [BlogController::class, 'destroy']);
// });
