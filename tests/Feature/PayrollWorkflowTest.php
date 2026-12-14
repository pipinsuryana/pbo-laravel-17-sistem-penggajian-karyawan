<?php

namespace Tests\Feature;

use App\Models\Allowance;
use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Position;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function makeEmployee(float $baseSalary = 4000000): Employee
    {
        $position = Position::create([
            'name' => 'Staff Workflow',
            'description' => 'Jabatan uji workflow',
            'base_salary' => $baseSalary,
        ]);

        return Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP-WF-001',
            'name' => 'Budi Santoso',
            'email' => 'budi.uji@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2024-02-01',
            'status' => 'active',
        ]);
    }

    public function test_admin_can_create_payroll_with_correct_totals_and_details(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = $this->makeEmployee(4000000);

        Allowance::create([
            'name' => 'Tunjangan Makan',
            'description' => 'Per bulan',
            'amount' => 500000,
            'type' => 'fixed',
            'is_active' => true,
        ]);

        Deduction::create([
            'name' => 'BPJS',
            'description' => '2.5% dari gaji pokok',
            'amount' => 2.5,
            'type' => 'percentage',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.payrolls.store'), [
            'employee_id' => $employee->id,
            'period' => '2026-12',
        ]);

        $payroll = Payroll::first();

        $response->assertRedirect(route('admin.payrolls.show', $payroll));
        $response->assertSessionHas('success');

        $this->assertNotNull($payroll);
        $this->assertSame('draft', $payroll->status);
        $this->assertSame(4000000.0, (float) $payroll->basic_salary);
        $this->assertSame(500000.0, (float) $payroll->total_allowances);
        $this->assertSame(100000.0, (float) $payroll->total_deductions);
        $this->assertSame(4400000.0, (float) $payroll->net_salary);

        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'component_name' => 'Tunjangan Makan',
            'component_type' => 'allowance',
            'amount' => 500000,
        ]);
        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'component_name' => 'BPJS',
            'component_type' => 'deduction',
            'amount' => 100000,
        ]);
    }

    public function test_duplicate_create_keeps_single_payroll_record(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = $this->makeEmployee();

        $this->actingAs($admin)->post(route('admin.payrolls.store'), [
            'employee_id' => $employee->id,
            'period' => '2026-12',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.payrolls.create'))
            ->post(route('admin.payrolls.store'), [
                'employee_id' => $employee->id,
                'period' => '2026-12',
            ])
            ->assertSessionHasErrors(['employee_id']);

        $this->assertSame(1, Payroll::where('employee_id', $employee->id)->count());
    }

    public function test_admin_can_mark_payroll_as_paid_via_http(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = $this->makeEmployee();

        $payroll = app(PayrollService::class)->generatePayroll($employee, '2026-12');

        $response = $this->actingAs($admin)
            ->from(route('admin.payrolls.show', $payroll))
            ->patch(route('admin.payrolls.mark-as-paid', $payroll));

        $response->assertRedirect(route('admin.payrolls.show', $payroll));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('payrolls', [
            'id' => $payroll->id,
            'status' => 'paid',
        ]);
        $this->assertSame(now()->toDateString(), $payroll->fresh()->payment_date->toDateString());
    }

    public function test_second_payment_attempt_is_rejected_and_payment_date_preserved(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = $this->makeEmployee();

        $service = app(PayrollService::class);
        $payroll = $service->generatePayroll($employee, '2026-12');
        $service->markAsPaid($payroll, '2026-12-01');

        $this->actingAs($admin)
            ->from(route('admin.payrolls.show', $payroll))
            ->patch(route('admin.payrolls.mark-as-paid', $payroll))
            ->assertRedirect(route('admin.payrolls.show', $payroll))
            ->assertSessionHasErrors(['status']);

        $this->assertDatabaseHas('payrolls', [
            'id' => $payroll->id,
            'status' => 'paid',
        ]);
        $this->assertSame('2026-12-01', $payroll->fresh()->payment_date->toDateString());
    }
}