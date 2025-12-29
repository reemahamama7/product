<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;
use App\Models\Category;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\BrandController;
use App\Http\Controllers\API\BlogController;
Route::get( '/categories', [ CategoryController::class, 'index' ] );

Route::get( '/products', [ ProductController::class, 'index' ] );
Route::get( '/categories', fn() => \App\Models\Category::select( 'name', 'slug' )->get() );

// BRANDS
Route::apiResource( 'brands', BrandController::class );
Route::middleware( [ 'api' ] )
->get( 'brands', [ BrandController::class, 'index' ] );

Route::prefix('blogs')->group(function () {
    Route::get('/', [BlogController::class, 'index']);
    Route::get('/recent', [BlogController::class, 'recent']);
    Route::get('/{slug}', [BlogController::class, 'show']);
});
// التصنيفات
Route::get('/blog/categories', [CategoryController::class, 'index']);