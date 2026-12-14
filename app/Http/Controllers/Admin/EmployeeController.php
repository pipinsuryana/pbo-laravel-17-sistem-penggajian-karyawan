<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreEmployeeRequest;
use App\Http\Requests\Admin\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $positionId = $request->integer('position_id') ?: null;
        $employmentType = $request->string('employment_type')->toString();
        $status = $request->string('status')->toString();

        $employees = Employee::query()
            ->with(['position', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('employee_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($positionId !== null, fn ($query) => $query->where('position_id', $positionId))
            ->when(in_array($employmentType, ['permanent', 'contract'], true), fn ($query) => $query->where('employment_type', $employmentType))
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $positions = Position::query()->orderBy('name')->get();

        return view('admin.employees.index', [
            'employees' => $employees,
            'positions' => $positions,
            'filters' => [
                'search' => $search,
                'position_id' => $positionId,
                'employment_type' => $employmentType,
                'status' => $status,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.employees.create', [
            'positions' => Position::query()->orderBy('name')->get(),
            'availableUsers' => $this->availableUsers(),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        Employee::create($request->validated());

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function show(Employee $employee): View
    {
        $employee->load([
            'position',
            'user',
            'payrolls' => fn ($query) => $query->latest()->limit(5),
        ]);

        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', [
            'employee' => $employee,
            'positions' => Position::query()->orderBy('name')->get(),
            'availableUsers' => $this->availableUsers($employee),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validated());

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        if ($employee->payrolls()->exists()) {
            return redirect()
                ->route('admin.employees.index')
                ->with('error', 'Karyawan tidak dapat dihapus karena sudah memiliki riwayat penggajian.');
        }

        $employee->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data karyawan berhasil dihapus.');
    }

    /**
     * @return Collection<int, User>
     */
    private function availableUsers(?Employee $currentEmployee = null): Collection
    {
        return User::query()
            ->where('role', 'user')
            ->where(function ($query) use ($currentEmployee): void {
                $query->whereDoesntHave('employee');

                if ($currentEmployee?->user_id !== null) {
                    $query->orWhere('id', $currentEmployee->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
}
