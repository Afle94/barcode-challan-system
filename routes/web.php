<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChallanController;
use App\Http\Controllers\PartyController;
use App\Http\Controllers\AgentController;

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

Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');

Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
    ->name('products.edit')
    ->middleware('auth');

Route::post('/products/{id}/update', [ProductController::class, 'update'])
    ->name('products.update')
    ->middleware('auth');

Route::post('/products/{id}/delete', [ProductController::class, 'destroy'])
    ->name('products.delete')
    ->middleware('auth');
Route::post('/products/delete-all',[ProductController::class,'deleteAll'])
    ->name('products.deleteAll');


Route::get('/create-challan', [ChallanController::class, 'create'])
    ->name('challan.create');

Route::post('/store-challan', [ChallanController::class, 'store'])
    ->name('challan.store');

Route::get('/fetch-product/{barcode}', [ChallanController::class, 'fetchProduct']);
Route::get('/challan-list', [ChallanController::class, 'index'])->name('challan.index');
Route::get('/challan-edit/{id}', [ChallanController::class, 'edit'])->name('challan.edit');
Route::post('/challan-update/{id}', [ChallanController::class, 'update'])->name('challan.update');
Route::delete('/challan-delete/{id}', [ChallanController::class, 'destroy'])->name('challan.destroy');
Route::get('/challans', [ChallanController::class, 'challan_list'])->name('challans');
Route::get('/view_challan/{id}', [Challancontroller::class, 'show_challan'])->name('showchallan');
Route::get('/pdf_challan/{id}/pdf', [ChallanController::class, 'download_pdf'])->name('challanpdf');
Route::get('/challan/{id}/print', [ChallanController::class, 'printView'])
    ->name('print');

Route::get('/challanstore/{id}/edit', [ChallanController::class, 'edit'])
    ->name('challanstoreedit');

// Update
Route::put('/challanstore/{id}/update', [ChallanController::class, 'update'])
    ->name('challanstoreupdate');

Route::get('/agent-master',[AgentController::class,'create'])->name('agents.create');
Route::post('/agent-store',[AgentController::class,'store'])->name('agents.store');
Route::get('/agent-list',[AgentController::class,'list'])->name('agents.list');
Route::get('/agent-edit/{id}',[AgentController::class,'edit'])->name('agents.edit');

Route::post('/agent-update/{id}',[AgentController::class,'update'])->name('agents.update');

Route::post('/agent-delete/{id}',[AgentController::class,'delete'])->name('agents.delete');


Route::get('/party-master',[PartyController::class,'create'])->name('parties.create');
Route::post('/party-store',[PartyController::class,'store'])->name('parties.store');
Route::get('/party-list',[PartyController::class,'list'])->name('parties.list');
Route::get('/party-edit/{id}',[PartyController::class,'edit'])->name('parties.edit');

Route::post('/party-update/{id}',[PartyController::class,'update'])->name('parties.update');

Route::post('/party-delete/{id}',[PartyController::class,'delete'])->name('parties.delete');
Route::post('/agent-import', [AgentController::class, 'import'])->name('agent.import');
Route::get('/agent-upload', [AgentController::class, 'uploadPage'])->name('agents.uploads');
Route::get('/party-upload', [PartyController::class, 'uploadPage'])->name('party.upload');

Route::post('/party-import', [PartyController::class, 'import'])->name('party.import');
Route::get('/get-party-gst/{name}', function($name){
    $party = \App\Models\Party::where('name', $name)->first();

    return response()->json([
        'gst_no' => $party->gst_no ?? ''
    ]);
});

Route::post('/products/delete-selected', [ProductController::class, 'deleteSelected'])
->name('products.deleteSelected');
Route::post('/challans/delete-selected', [ChallanController::class, 'deleteSelected'])
    ->name('challans.deleteSelected');

Route::post('/party-delete-selected', [PartyController::class, 'deleteSelected'])
->name('parties.deleteSelected');
Route::post('/agent-delete-selected', [AgentController::class, 'deleteSelected'])
->name('agents.deleteSelected');

Route::get('/print-selected-challans', [ChallanController::class, 'printSelected'])
->name('challan.printSelected');
Route::get('/products-export', [ProductController::class, 'export'])->name('products.export');
Route::get('/fetch-bale/{bale_no}', [ChallanController::class, 'fetchByBale']);
Route::post('/challan-Monthly-report', [ChallanController::class, 'exportReport']);

