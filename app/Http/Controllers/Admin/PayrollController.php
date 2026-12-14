<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarkPayrollAsPaidRequest;
use App\Http\Requests\Admin\StorePayrollRequest;
use App\Models\Employee;
use App\Models\Payroll;
use App\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class PayrollController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $period = $request->string('period')->trim()->toString();
        $status = $request->string('status')->toString();

        $payrolls = Payroll::query()
            ->with('employee.position')
            ->when($search !== '', function ($query) use ($search): void {
                $query->whereHas('employee', function ($employeeQuery) use ($search): void {
                    $employeeQuery->where(function ($subQuery) use ($search): void {
                        $subQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('employee_number', 'like', "%{$search}%");
                    });
                });
            })
            ->when($period !== '', fn ($query) => $query->where('period', $period))
            ->when(in_array($status, ['draft', 'paid'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payrolls.index', [
            'payrolls' => $payrolls,
            'filters' => [
                'search' => $search,
                'period' => $period,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        $employees = Employee::query()
            ->with('position')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.payrolls.create', [
            'employees' => $employees,
        ]);
    }

    public function store(StorePayrollRequest $request, PayrollService $payrollService): RedirectResponse
    {
        $validated = $request->validated();

        $employee = Employee::query()
            ->with('position')
            ->where('status', 'active')
            ->findOrFail($validated['employee_id']);

        try {
            $payroll = $payrollService->generatePayroll(
                $employee,
                $validated['period']
            );

            return redirect()
                ->route('admin.payrolls.show', $payroll)
                ->with('success', 'Penggajian berhasil dibuat.');
        } catch (RuntimeException|InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors(['employee_id' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors(['employee_id' => 'Terjadi kesalahan saat memproses penggajian.']);
        }
    }

    public function show(Payroll $payroll): View
    {
        $payroll->load('employee.position', 'details');

        return view('admin.payrolls.show', [
            'payroll' => $payroll,
        ]);
    }

    public function markAsPaid(MarkPayrollAsPaidRequest $request, Payroll $payroll, PayrollService $payrollService): RedirectResponse
    {
        try {
            $payrollService->markAsPaid($payroll);

            return redirect()
                ->route('admin.payrolls.show', $payroll)
                ->with('success', 'Penggajian berhasil ditandai sebagai dibayar.');
        } catch (RuntimeException $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'status' => 'Terjadi kesalahan saat menandai penggajian sebagai dibayar.',
            ]);
        }
    }
}
