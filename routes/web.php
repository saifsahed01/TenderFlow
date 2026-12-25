<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DeficitController;


Route::get('/', function () {
    return view('welcome');
});

// $middleware->alias([
//     'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
//     'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
//     'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
// ]);

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/audits', [AuditLogController::class, 'index'])->name('audits.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});





Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/products/{product}/serials', [ProductController::class, 'addSerials'])->name('products.serials.store');
    Route::post('/units/{unit}/defective', [ProductController::class, 'markDefective'])->name('units.defective');
    Route::get('/serial-lookup', [ProductController::class, 'lookupSerial'])->name('serials.lookup');
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    Route::get('/projects/{project}/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/projects/{project}/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::post('/documents/{document}/revise', [DocumentController::class, 'createRevision'])->name('documents.revise');
    Route::post('/documents/{document}/approve', [DocumentController::class, 'approveQuotation'])->name('documents.approve');
    Route::post('/documents/{document}/challan', [DocumentController::class, 'createChallan'])->name('documents.challan');
    Route::post('/documents/{document}/bill', [DocumentController::class, 'createBill'])->name('documents.bill');
    Route::post('/documents/{document}/cancel', [DocumentController::class, 'cancel'])->name('documents.cancel');

    Route::get('/documents/{document}/pdf', [DocumentController::class, 'exportPdf'])->name('documents.pdf');
    

    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::get('/vendors/create', [VendorController::class, 'create'])->name('vendors.create');
    Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
    Route::get('/vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show');
    Route::post('/vendors/{vendor}/payments', [VendorController::class, 'recordPayment'])->name('vendors.payments.store');

    Route::get('/procurements', [ProcurementController::class, 'index'])->name('procurements.index');
    Route::get('/procurements/create', [ProcurementController::class, 'create'])->name('procurements.create');
    Route::post('/procurements', [ProcurementController::class, 'store'])->name('procurements.store');
    Route::get('/procurements/{procurement}', [ProcurementController::class, 'show'])->name('procurements.show');

    Route::post('/clients/{client}/payments', [ClientController::class, 'recordPayment'])->name('clients.payments.store');

    Route::get('/audits', [AuditLogController::class, 'index'])->name('audits.index');
    
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/deficits', [DeficitController::class, 'index'])->name('deficits.index');
});

require __DIR__.'/auth.php';
