<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allowance;
use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Position;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $latestPeriod = Payroll::query()->max('period') ?? now()->format('Y-m');

        $stats = [
            'total_employees' => Employee::query()->count(),
            'active_employees' => Employee::query()->where('status', 'active')->count(),
            'total_positions' => Position::query()->count(),
            'active_allowances' => Allowance::query()->where('is_active', true)->count(),
            'active_deductions' => Deduction::query()->where('is_active', true)->count(),
            'total_payrolls' => Payroll::query()->count(),
            'draft_payrolls' => Payroll::query()->where('status', 'draft')->count(),
            'paid_payrolls' => Payroll::query()->where('status', 'paid')->count(),
            'latest_period' => $latestPeriod,
            'latest_period_total' => (float) Payroll::query()
                ->where('period', $latestPeriod)
                ->sum('net_salary'),
        ];

        $recentPayrolls = Payroll::query()
            ->with(['employee.position'])
            ->latest()
            ->limit(5)
            ->get();

        $positionsSummary = Position::query()
            ->withCount('employees')
            ->orderByDesc('employees_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentPayrolls' => $recentPayrolls,
            'positionsSummary' => $positionsSummary,
        ]);
    }
}
