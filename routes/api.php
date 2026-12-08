<?php

use App\Http\Controllers\productController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Store;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\CartController;



use App\Http\Controllers\FavoriteController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [LoginRegisterController::class, 'register']);
Route::post('/login', [LoginRegisterController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () { 
    Route::controller(LoginRegisterController::class)->group(function () { 
        
        Route::post('/edit', 'edit'); 
        Route::post('/logout', 'logout'); 
        Route::get('/viewPersonalInfo', 'viewPersonalInfo');  
        
        Route::post('/addToFav/{id}', [FavoriteController::class, 'addToFavorites']);
        Route::delete('/removeFromFav/{id}', [FavoriteController::class, 'removeFromFavorites']);
        Route::get('/favorites', [FavoriteController::class, 'listFavorites']);
        
        Route::post('/addToCart/{id}', [CartController::class, 'addToCart']);
        Route::get('/cart', [CartController::class, 'listCartItems']);
        Route::delete('/deleteItem/{id}', [CartController::class, 'deleteItem']);
  
    }); 
    });


Route::get('/search', [StoreController::class, 'searchStores']);
Route::get('/listAll', [StoreController::class, 'listStores']); 
Route::post('/updateStore/{id}', [StoreController::class, 'updateStore']); 
Route::post('/myThings', [StoreController::class, 'newStore']);
Route::delete('/deleteMe/{id}', [StoreController::class, 'deleteStore']);

Route::get('/searching', [ProductController::class, 'searchProducts']);
Route::get('/list/{id}', [productController::class, 'listProductsByStore']); 
Route::get('/detail/{id}', [productController::class, 'detailProduct']); 

Route::post('/new', [productController::class, 'newProduct']);

Route::post('/updateProduct/{id}', [productController::class, 'updateProduct']); 
Route::delete('/delete/{id}', [productController::class, 'deleteProduct']);

