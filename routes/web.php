<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\RevenuController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/dashboard/data', [DashboardController::class, 'apiData']);
    
    // Route de test
    Route::get('/test-client', [TestController::class, 'form'])->name('test.client');
    Route::post('/test-client-store', [ClientController::class, 'testStore'])->name('test.client.store');
    Route::get('/test-simple', function() {
        return view('test-simple');
    });
    
    // Routes clients
    Route::resource('clients', ClientController::class);
    Route::get('/clients/search', [ClientController::class, 'search'])->name('clients.search');
    Route::get('/api/clients', [ClientController::class, 'apiClients']);
    Route::get('/clients/export', [ClientController::class, 'export'])->name('clients.export');
    Route::post('/clients/{client}/archive', [ClientController::class, 'archive'])->name('clients.archive');
    Route::patch('/clients/{client}/toggle-status', [ClientController::class, 'toggleStatus'])->name('clients.toggleStatus');
    
    // Routes rendez-vous
    Route::resource('rendez-vous', RendezVousController::class)->parameters([
        'rendez-vous' => 'rendezVous'
    ]);
    Route::get('/rendez-vous/search', [RendezVousController::class, 'search'])->name('rendez-vous.search');
    Route::patch('/rendez-vous/{rendezVous}/statut', [RendezVousController::class, 'updateStatut'])->name('rendez-vous.updateStatut');
    
    // Routes services
    Route::resource('services', ServiceController::class);
    Route::get('/api/services', [ServiceController::class, 'apiServices']);
    
    // Routes employees
    Route::resource('employees', EmployeeController::class);
    Route::get('/api/employees', [EmployeeController::class, 'apiEmployees']);
    
    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');
    
    Route::get('/stock', function () {
        return view('stock.index');
    })->name('stock.index');
    
    // Routes revenus
    Route::get('/revenu', [RevenuController::class, 'index'])->name('revenu.index');
    Route::get('/api/revenu/services', [RevenuController::class, 'apiServicesData']);
    Route::get('/api/revenu/ca-mensuel', [RevenuController::class, 'apiCAMensuel']);
});
