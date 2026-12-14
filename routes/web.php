<?php

use App\Http\Controllers\Admin\AllowanceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DeductionController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\PayrollReportController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    $employee = $user->employee()->with('position')->first();

    return view('dashboard', [
        'employee' => $employee,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::resource('positions', PositionController::class)
            ->except(['show']);

        Route::resource('employees', EmployeeController::class);

        Route::resource('allowances', AllowanceController::class)
            ->except(['show']);

        Route::resource('deductions', DeductionController::class)
            ->except(['show']);

        Route::resource('payrolls', PayrollController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::patch('payrolls/{payroll}/mark-as-paid', [PayrollController::class, 'markAsPaid'])
            ->name('payrolls.mark-as-paid');

        Route::get('payroll-reports', [PayrollReportController::class, 'index'])
            ->name('payroll-reports.index');
    });
