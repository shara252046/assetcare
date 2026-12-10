<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\PublicReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\WarrantyController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\AssetHistoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TechAuthController;
use App\Http\Controllers\TechPortalController;

use Illuminate\Support\Facades\Route;

// 1. PUBLIC ROUTES (Login chara access kora jabe)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

//login page secton;.........
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
//

Route::get('/report/{code}', [PublicReportController::class, 'show'])
    ->where('code', '[A-Z]{2}-[0-9]{2,4}')->name('report.show');
Route::post('/report/{code}', [PublicReportController::class, 'store'])
    ->where('code', '[A-Z]{2}-[0-9]{2,4}')->middleware('throttle:5,1')->name('report.store');


//TECHNICIAN ROUTES (Technician Login er jonno)
// Eita Public route er moto e kore dite hobe, karon Technician der session `admin` login theke alada
Route::get('/tech/login', [TechAuthController::class, 'showLogin'])->name('tech.login');
Route::post('/tech/login', [TechAuthController::class, 'login'])->name('tech.login.attempt');
Route::post('/tech/logout', [TechAuthController::class, 'logout'])->name('tech.logout');

Route::middleware(['web'])->prefix('tech')->name('tech.')->group(function () {
    Route::get('/', [TechPortalController::class, 'index'])->name('tickets');
    Route::get('/tickets/{ticket}', [TechPortalController::class, 'show'])->name('ticket');
    Route::patch('/tickets/{ticket}', [TechPortalController::class, 'update'])->name('ticket.update');
});


    // 3. PROTECTED ROUTES (Admin Login korte hobe)
    Route::middleware('auth')->group(function () {
    
    // Dashboard & Assets
    Route::get('/', [AssetController::class, 'index'])->name('admin.home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //add new asset, asset and tecket section;.......
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');

    //qr section, asset and ticket
    Route::get('/assets/{asset:code}/qr', [AssetController::class, 'qr'])->name('assets.qr');
    Route::patch('/assets/{asset:code}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset:code}', [AssetController::class, 'destroy'])->name('assets.destroy');
    
    // Asset History, Upcoming Maintenance, Warranty Expiring (30 Days) section;....... and qr section, asset and ticket
    Route::get('/assets/{asset:code}/history', [AssetHistoryController::class, 'show'])->name('assets.history');

    // Tickets
    //recent ticket section;.................
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');

    // Maintenance Schedule
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::patch('/maintenance/{asset:code}', [MaintenanceController::class, 'update'])->name('maintenance.update');
    Route::post('/maintenance/run', [MaintenanceController::class, 'run'])->name('maintenance.run');

    // Warranty
    Route::get('/warranty', [WarrantyController::class, 'index'])->name('warranty.index');

    // Technicians
    Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians.index');
    Route::post('/technicians', [TechnicianController::class, 'store'])->name('technicians.store'); //technician er name, email, phone store kore;
    
    // Technician er Login info set korar jonno ei route ta use kora hoi
    Route::patch('/technicians/{technician}/credentials', [TechnicianController::class, 'credentials'])->name('technicians.credentials');
    
    Route::delete('/technicians/{technician}', [TechnicianController::class, 'destroy'])->name('technicians.destroy');
});