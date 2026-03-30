<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $stats = [
        'open_services' => \App\Models\Service::where('status', 'Open')->count(),
        'today_services' => \App\Models\Service::whereDate('created_at', today())->count(),
        'total_customers' => \App\Models\Customer::count(),
        'overdue_vehicles' => \App\Models\Vehicle::where('next_service_date', '<', now())->count(),
        'unpaid_services' => \App\Models\Service::whereRaw('(total_cost - (SELECT COALESCE(SUM(amount_paid), 0) FROM payments WHERE payments.service_id = services.id)) > 0')->count(),
    ];
    return view('dashboard', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Services ─────────────────────────────────────────────────────────────
    // IMPORTANT: Custom routes must come BEFORE Route::resource to avoid
    // the {service} wildcard swallowing static segments like "create/new".
    Route::get('services/create/new', [\App\Http\Controllers\ServiceController::class, 'createNew'])->name('services.createNew');
    Route::get('services/returning', [\App\Http\Controllers\ServiceController::class, 'returning'])->name('services.returning');
    Route::get('services/create/{vehicle}', [\App\Http\Controllers\ServiceController::class, 'createForVehicle'])->name('services.createForVehicle');
    Route::get('services/{service}/checklist', [\App\Http\Controllers\ChecklistController::class, 'show'])->name('services.checklist');
    Route::post('services/{service}/checklist', [\App\Http\Controllers\ChecklistController::class, 'update'])->name('services.checklist.update');
    Route::post('services/{service}/close', [\App\Http\Controllers\ServiceController::class, 'close'])->name('services.close');
    Route::get('services/{service}/print-checklist', [\App\Http\Controllers\ServiceController::class, 'printChecklist'])->name('services.print-checklist');
    Route::get('services/{service}/print-report', [\App\Http\Controllers\ServiceController::class, 'printReport'])->name('services.print-report');
    Route::resource('services', \App\Http\Controllers\ServiceController::class);

    // ── Customers ─────────────────────────────────────────────────────────────
    Route::get('customers/search', [\App\Http\Controllers\CustomerController::class, 'search'])->name('customers.search');
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);

    // ── Vehicles ──────────────────────────────────────────────────────────────
    Route::get('vehicles/lookup', [\App\Http\Controllers\VehicleController::class, 'lookup'])->name('vehicles.lookup');
    Route::resource('vehicles', \App\Http\Controllers\VehicleController::class);

    // ── Reports ───────────────────────────────────────────────────────────────
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/overdue', [\App\Http\Controllers\ReportController::class, 'overdue'])->name('reports.overdue');
    Route::get('reports/by-date', [\App\Http\Controllers\ReportController::class, 'byDate'])->name('reports.byDate');
    Route::get('reports/by-vehicle-type', [\App\Http\Controllers\ReportController::class, 'byVehicleType'])->name('reports.byVehicleType');
    Route::get('reports/by-service-type', [\App\Http\Controllers\ReportController::class, 'byServiceType'])->name('reports.byServiceType');
    Route::get('reports/custom', [\App\Http\Controllers\ReportController::class, 'custom'])->name('reports.custom');

    // ── Payments ──────────────────────────────────────────────────────────────
    Route::get('services/{service}/payments', [\App\Http\Controllers\PaymentController::class, 'indexForService'])->name('payments.indexForService');
    Route::post('services/{service}/payments', [\App\Http\Controllers\PaymentController::class, 'store'])->name('services.payments.store');
    Route::resource('payments', \App\Http\Controllers\PaymentController::class)->only(['index', 'destroy']);

    // ── M-Pesa ──────────────────────────────────────────────────────────────
    Route::post('mpesa/callback', [\App\Http\Controllers\MpesaController::class, 'callback'])->name('mpesa.callback');
});

require __DIR__ . '/auth.php';
