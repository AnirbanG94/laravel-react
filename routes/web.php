<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AuthController;
use App\Models\UserMaster;

use App\Http\Controllers\MerchantController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CountryMasterController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\BookletController;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::get('/dashboard', function () {
    // $user = UserMaster::all(); 
    // return view('create',compact('user'));
})->middleware('auth');


Route::get('/test/create', [TestController::class, 'create'])->name('test.create');
Route::post('/test/store', [TestController::class, 'store'])->name('test.store');




// Merchant CRUD routes under auth middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/merchants', [MerchantController::class, 'index'])->name('merchant.index');
    Route::get('/merchants/create', [MerchantController::class, 'create'])->name('merchant.create');
    Route::post('/merchants', [MerchantController::class, 'store'])->name('merchant.store');
    Route::get('/merchants/{id}/edit', [MerchantController::class, 'edit'])->name('merchant.edit');
    Route::put('/merchants/{id}', [MerchantController::class, 'update'])->name('merchant.update');


    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');

    Route::get('/order-details', [OrderController::class, 'viewdetail'])->name('orders.index');
    Route::post('/order-details/create', [OrderController::class, 'storeDetail'])->name('order-details.store');




    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/fetch-products', [ProductController::class, 'fetchProducts']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);



    Route::get('/countries', [CountryMasterController::class, 'index'])->name('countries.index');
    Route::post('/countries/create', [CountryMasterController::class, 'create'])->name('countries.create');



    Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');

    // AJAX
    Route::get('/get-states/{country_id}', [LocationController::class, 'getStates']);
    Route::get('/get-cities/{state_id}', [LocationController::class, 'getCities']);

    // CRUD
    Route::get('/fetch-cities', [LocationController::class, 'fetchCities']);
    Route::post('/store-city', [LocationController::class, 'storeCity']);
    Route::put('/update-city/{id}', [LocationController::class, 'updateCity']);
    Route::delete('/delete-city/{id}', [LocationController::class, 'deleteCity']);

    Route::get('/states', [StateController::class, 'index'])->name('states.index');
    Route::post('/states/create', [StateController::class, 'create'])->name('states.create');


    Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
    Route::post('/cities/store', [CityController::class, 'create'])->name('cities.store');


    Route::get('/booklet-view', [BookletController::class, 'view']);
    Route::get('/booklets', [BookletController::class, 'index']);
    Route::post('/booklet/store', [BookletController::class, 'store']);
});
