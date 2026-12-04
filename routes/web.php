
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\ReportController;

// Display login page
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Process login form
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Logout staff
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (temporary placeholder)
    Route::middleware('auth')->group(function () {


    Route::get('/dashboard', function () {
        $totalCustomers = \App\Models\Customer::count();

        $totalRepairs = \App\Models\Repair::count();

        $pendingRepairs = \App\Models\Repair::where('status', 'Pending')->count();

        $inProgressRepairs = \App\Models\Repair::where('status', 'In Progress')->count();

        $completedRepairs = \App\Models\Repair::where('status', 'Completed')->count();

        $totalRevenue = \App\Models\Billing::sum('amount_paid');

        return view('dashboard', compact(
            'totalCustomers',
            'totalRepairs',
            'pendingRepairs',
            'inProgressRepairs',
            'completedRepairs',
            'totalRevenue'
        ));
    })->name('dashboard');


    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::get('/customers/create', [CustomerController::class, 'create'])
    ->name('customers.create');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])
    ->name('customers.edit');

    Route::put('/customers/{id}', [CustomerController::class, 'update'])
        ->name('customers.update');

    Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])
    ->name('customers.destroy');

    // Repair Management
    Route::get('/repairs', [RepairController::class, 'index'])
        ->name('repairs.index');

    Route::get('/repairs/create', [RepairController::class, 'create'])
        ->name('repairs.create');

    Route::post('/repairs', [RepairController::class, 'store'])
        ->name('repairs.store');

    Route::get('/repairs/{id}/edit', [RepairController::class, 'edit'])->name('repairs.edit');
    Route::put('/repairs/{id}', [RepairController::class, 'update'])->name('repairs.update');
    Route::delete('/repairs/{id}', [RepairController::class, 'destroy'])->name('repairs.destroy');

    // Service routes
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Part routes
    Route::get('/parts', [PartController::class, 'index'])->name('parts.index');
    Route::get('/parts/create', [PartController::class, 'create'])->name('parts.create');
    Route::post('/parts', [PartController::class, 'store'])->name('parts.store');
    Route::get('/parts/{id}/edit', [PartController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{id}', [PartController::class, 'update'])->name('parts.update');
    Route::delete('/parts/{id}', [PartController::class, 'destroy'])->name('parts.destroy');

    // Billing routes
    Route::get('/billings', [BillingController::class, 'index'])->name('billings.index');
    Route::get('/billings/create/{repairId}', [BillingController::class, 'create'])->name('billings.create');
    Route::get('/billings/{id}/edit', [BillingController::class, 'edit'])->name('billings.edit');
    Route::put('/billings/{id}', [BillingController::class, 'update'])->name('billings.update');

    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

});

