<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChallanController;

Route::get('/', function () {
    return view('Auth.login');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// Route::get('/upload', function () {
//     return "Upload File Page";
// })->middleware('auth');

// Route::get('/create-challan', function () {
//     return "Create Challan Page";
// })->middleware('auth');

Route::get('/upload-file', [ProductController::class, 'showUpload'])
    ->name('upload.page')
    ->middleware('auth');

Route::post('/upload-file', [ProductController::class, 'uploadFile'])
    ->name('upload.file')
    ->middleware('auth');


Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index')
    ->middleware('auth');

Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
    ->name('products.edit')
    ->middleware('auth');

Route::post('/products/{id}/update', [ProductController::class, 'update'])
    ->name('products.update')
    ->middleware('auth');

Route::post('/products/{id}/delete', [ProductController::class, 'destroy'])
    ->name('products.delete')
    ->middleware('auth');

Route::get('/create-challan', [ChallanController::class, 'create'])
    ->name('challan.create');

Route::post('/store-challan', [ChallanController::class, 'store'])
    ->name('challan.store');

Route::get('/fetch-product/{barcode}', [ChallanController::class, 'fetchProduct']);
Route::get('/challan-list', [ChallanController::class, 'index'])->name('challan.index');
Route::get('/challan-edit/{id}', [ChallanController::class, 'edit'])->name('challan.edit');
Route::post('/challan-update/{id}', [ChallanController::class, 'update'])->name('challan.update');
Route::delete('/challan-delete/{id}', [ChallanController::class, 'destroy'])->name('challan.destroy');
