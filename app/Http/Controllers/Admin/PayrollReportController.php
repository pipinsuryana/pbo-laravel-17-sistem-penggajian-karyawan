<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->string('period')->trim()->toString();
        $year = $request->string('year')->trim()->toString();
        $employeeId = $request->integer('employee_id');
        $status = $request->string('status')->toString();

        $baseQuery = Payroll::query()
            ->when($period !== '', function ($q) use ($period) {
                $q->where('period', $period);
            })
            ->when($year !== '', function ($q) use ($year) {
                $q->where('period', 'like', "{$year}-%");
            })
            ->when($employeeId > 0, function ($q) use ($employeeId) {
                $q->where('employee_id', $employeeId);
            })
            ->when(in_array($status, ['draft', 'paid'], true), function ($q) use ($status) {
                $q->where('status', $status);
            });

        // Calculate summary BEFORE applying ordering/pagination to avoid
        // "Mixing of GROUP columns with no GROUP BY" error in MySQL.
        $summary = $this->calculateSummary($baseQuery);

        $payrolls = (clone $baseQuery)
            ->with(['employee.position'])
            ->latest('period')
            ->paginate(20)
            ->withQueryString();

        $employees = Employee::query()
            ->with('position')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $years = Payroll::query()
            ->selectRaw('DISTINCT SUBSTRING(period, 1, 4) as year')
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn ($y) => (int) $y)
            ->toArray();

        return view('admin.payroll-reports.index', [
            'payrolls' => $payrolls,
            'summary' => $summary,
            'employees' => $employees,
            'years' => $years,
            'filters' => [
                'period' => $period,
                'year' => $year,
                'employee_id' => $employeeId,
                'status' => $status,
            ],
        ]);
    }

    private function calculateSummary($query): array
    {
        // Clone the base query (without ORDER BY/LIMIT) for aggregation.
        // Use a fresh selectRaw to avoid carrying over any eager-load columns.
        $totals = (clone $query)
            ->selectRaw(
                'COUNT(DISTINCT employee_id) as employee_count,
                 COUNT(*) as payroll_count,
                 SUM(basic_salary) as total_basic,
                 SUM(total_allowances) as total_allowances,
                 SUM(total_deductions) as total_deductions,
                 SUM(net_salary) as total_net,
                 SUM(CASE WHEN status = \'paid\' THEN 1 ELSE 0 END) as paid_count,
                 SUM(CASE WHEN status = \'draft\' THEN 1 ELSE 0 END) as draft_count'
            )
            ->first();

        return [
            'total_employees' => (int) ($totals->employee_count ?? 0),
            'total_payrolls' => (int) ($totals->payroll_count ?? 0),
            'total_basic' => (float) ($totals->total_basic ?? 0),
            'total_allowances' => (float) ($totals->total_allowances ?? 0),
            'total_deductions' => (float) ($totals->total_deductions ?? 0),
            'total_net' => (float) ($totals->total_net ?? 0),
            'paid_count' => (int) ($totals->paid_count ?? 0),
            'draft_count' => (int) ($totals->draft_count ?? 0),
        ];
    }
}