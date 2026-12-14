<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollReportTest extends TestCase
{
    use RefreshDatabase;

    private Employee $employeeA;

    private Employee $employeeB;

    private function makePayroll(Employee $employee, string $period, string $status, float $basic, float $allowances, float $deductions): Payroll
    {
        return Payroll::create([
            'employee_id' => $employee->id,
            'period' => $period,
            'basic_salary' => $basic,
            'total_allowances' => $allowances,
            'total_deductions' => $deductions,
            'net_salary' => $basic + $allowances - $deductions,
            'status' => $status,
            'payment_date' => $status === 'paid' ? '2026-12-05' : null,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $position = Position::create([
            'name' => 'Staff Laporan',
            'description' => 'Jabatan uji laporan',
            'base_salary' => 4000000,
        ]);

        $this->employeeA = Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP-RPT-A',
            'name' => 'Andi Laporan',
            'email' => 'andi.laporan@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2024-01-01',
            'status' => 'active',
        ]);

        $this->employeeB = Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP-RPT-B',
            'name' => 'Bina Laporan',
            'email' => 'bina.laporan@example.com',
            'employment_type' => 'contract',
            'hire_date' => '2024-03-01',
            'status' => 'active',
        ]);

        $this->makePayroll($this->employeeA, '2026-12', 'paid', 4000000, 500000, 200000);
        $this->makePayroll($this->employeeB, '2026-12', 'draft', 3000000, 300000, 100000);
        $this->makePayroll($this->employeeA, '2026-11', 'paid', 4000000, 500000, 200000);
        $this->makePayroll($this->employeeB, '2025-12', 'draft', 3000000, 0, 0);
    }

    public function test_admin_can_view_payroll_report_with_summary(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.payroll-reports.index'));

        $response->assertOk();
        $response->assertSee('Andi Laporan');
        $response->assertSee('Bina Laporan');
        $response->assertSee('2026-12');

        $summary = $response->viewData('summary');

        $this->assertSame(4, $summary['total_payrolls']);
        $this->assertSame(2, $summary['total_employees']);
        $this->assertSame(14000000.0, $summary['total_basic']);
        $this->assertSame(1300000.0, $summary['total_allowances']);
        $this->assertSame(500000.0, $summary['total_deductions']);
        $this->assertSame(14800000.0, $summary['total_net']);
        $this->assertSame(2, $summary['paid_count']);
        $this->assertSame(2, $summary['draft_count']);
    }

    public function test_regular_user_cannot_access_payroll_report(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.payroll-reports.index'))
            ->assertForbidden();
    }

    public function test_report_filter_by_period(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.payroll-reports.index', ['period' => '2026-12'])
        );

        $response->assertOk();

        $summary = $response->viewData('summary');

        $this->assertSame(2, $summary['total_payrolls']);
        $this->assertSame(7500000.0, $summary['total_net']);
        $response->assertDontSee('2025-12');
    }

    public function test_report_filter_by_year(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.payroll-reports.index', ['year' => '2025'])
        );

        $response->assertOk();

        $summary = $response->viewData('summary');

        $this->assertSame(1, $summary['total_payrolls']);
        $this->assertSame(1, $summary['total_employees']);
        $this->assertSame(3000000.0, $summary['total_net']);

        $visibleEmployeeIds = collect($response->viewData('payrolls')->items())
            ->pluck('employee_id')->all();

        $this->assertContains($this->employeeB->id, $visibleEmployeeIds);
        $this->assertNotContains($this->employeeA->id, $visibleEmployeeIds);
    }

    public function test_report_filter_by_employee(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.payroll-reports.index', ['employee_id' => $this->employeeA->id])
        );

        $response->assertOk();

        $summary = $response->viewData('summary');

        $this->assertSame(2, $summary['total_payrolls']);
        $this->assertSame(1, $summary['total_employees']);
        $this->assertSame(8600000.0, $summary['total_net']);

        $visibleEmployeeIds = collect($response->viewData('payrolls')->items())
            ->pluck('employee_id')->all();

        $this->assertContains($this->employeeA->id, $visibleEmployeeIds);
        $this->assertNotContains($this->employeeB->id, $visibleEmployeeIds);
    }

    public function test_report_with_employee_id_zero_shows_all_employees(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.payroll-reports.index', ['employee_id' => 0])
        );

        $response->assertOk();

        $summary = $response->viewData('summary');

        $this->assertSame(4, $summary['total_payrolls']);
        $this->assertSame(2, $summary['total_employees']);
        $response->assertSee('Andi Laporan');
        $response->assertSee('Bina Laporan');
    }

    public function test_report_filter_by_status_paid(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.payroll-reports.index', ['status' => 'paid'])
        );

        $response->assertOk();

        $summary = $response->viewData('summary');

        $this->assertSame(2, $summary['total_payrolls']);
        $this->assertSame(2, $summary['paid_count']);
        $this->assertSame(0, $summary['draft_count']);
        $this->assertSame(8600000.0, $summary['total_net']);
    }

    public function test_report_filter_by_status_draft(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(
            route('admin.payroll-reports.index', ['status' => 'draft'])
        );

        $response->assertOk();

        $summary = $response->viewData('summary');

        $this->assertSame(2, $summary['total_payrolls']);
        $this->assertSame(0, $summary['paid_count']);
        $this->assertSame(2, $summary['draft_count']);
        $this->assertSame(6200000.0, $summary['total_net']);
    }
}