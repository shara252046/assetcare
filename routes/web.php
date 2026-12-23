<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDetailController;
use App\Http\Controllers\AssetHistoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepreciationController;
use App\Http\Controllers\DowntimeController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\TechAuthController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\TechPortalController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WarrantyController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// ---------- PUBLIC ----------
Route::view('/', 'landing')->name('landing');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/report/{code}', [PublicReportController::class, 'show'])
    ->where('code', '[A-Z]{2}-[0-9]{2,4}')->name('report.show');
Route::post('/report/{code}', [PublicReportController::class, 'store'])
    ->where('code', '[A-Z]{2}-[0-9]{2,4}')->middleware('throttle:5,1')->name('report.store');

// ---------- TECHNICIAN ----------
Route::get('/tech/login', [TechAuthController::class, 'showLogin'])->name('tech.login');
Route::post('/tech/login', [AuthController::class, 'login'])->name('tech.login.attempt');
Route::post('/tech/logout', [TechAuthController::class, 'logout'])->name('tech.logout');

Route::prefix('tech')->name('tech.')->group(function () {
    Route::get('/', [TechPortalController::class, 'index'])->name('tickets');
    Route::get('/tickets/{ticket}', [TechPortalController::class, 'show'])->name('ticket');
    Route::patch('/tickets/{ticket}', [TechPortalController::class, 'update'])->name('ticket.update');
});

// ---------- ADMIN (login lagbe) ----------
Route::middleware('auth')->group(function () {

    Route::get('/admin', [AssetController::class, 'index'])->name('admin.home');

     // Search
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/search/suggest', [SearchController::class, 'suggest'])->name('search.suggest');


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Assets
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset:code}/qr', [AssetController::class, 'qr'])->name('assets.qr');
    Route::patch('/assets/{asset:code}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset:code}', [AssetController::class, 'destroy'])->name('assets.destroy');
    Route::get('/assets/{asset:code}/history', [AssetHistoryController::class, 'show'])->name('assets.history');

    // Asset registry / lifecycle
    Route::get('/assets/{asset:code}/details', [AssetDetailController::class, 'show'])->name('assets.details');
    Route::patch('/assets/{asset:code}/details', [AssetDetailController::class, 'update'])->name('assets.details.update');
    Route::post('/assets/{asset:code}/status', [AssetDetailController::class, 'status'])->name('assets.status');

    // Tickets
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');

    // Maintenance
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance/run', [MaintenanceController::class, 'run'])->name('maintenance.run');
    Route::patch('/maintenance/{asset:code}', [MaintenanceController::class, 'update'])->name('maintenance.update');

    // Warranty
    Route::get('/warranty', [WarrantyController::class, 'index'])->name('warranty.index');

    // Technicians
    Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');
        Route::get('/technicians/{technician}', [TechnicianController::class, 'show'])->name('technicians.show');
    Route::post('/technicians', [TechnicianController::class, 'store'])->name('technicians.store');
    Route::patch('/technicians/{technician}/credentials', [TechnicianController::class, 'credentials'])->name('technicians.credentials');
    Route::delete('/technicians/{technician}', [TechnicianController::class, 'destroy'])->name('technicians.destroy');

    // Vendors
    Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
    Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
    Route::get('/vendors/{vendor}', [VendorController::class, 'show'])->name('vendors.show');
    Route::patch('/vendors/{vendor}', [VendorController::class, 'update'])->name('vendors.update');
    Route::delete('/vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');

    // Budget, Downtime, Depreciation
    Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');
    Route::post('/budget', [BudgetController::class, 'save'])->name('budget.save');
    Route::get('/downtime', [DowntimeController::class, 'index'])->name('downtime.index');
    Route::get('/depreciation', [DepreciationController::class, 'index'])->name('depreciation.index');
});