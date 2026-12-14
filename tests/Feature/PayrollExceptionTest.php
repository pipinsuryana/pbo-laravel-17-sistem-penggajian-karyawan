<?php

namespace Tests\Feature;

use App\Exceptions\NegativeNetSalaryException;
use App\Exceptions\PayrollAlreadyExistsException;
use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class PayrollExceptionTest extends TestCase
{
    use RefreshDatabase;

    private function makeEmployee(float $baseSalary = 5000000): Employee
    {
        $position = Position::create([
            'name' => 'Staff Uji',
            'description' => 'Jabatan uji',
            'base_salary' => $baseSalary,
        ]);

        return Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP-EXC-001',
            'name' => 'Andi Saputra',
            'email' => 'andi.uji@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2024-01-10',
            'status' => 'active',
        ]);
    }

    public function test_generate_payroll_twice_throws_payroll_already_exists_exception(): void
    {
        $service = app(PayrollService::class);
        $employee = $this->makeEmployee();

        $service->generatePayroll($employee, '2026-12');

        try {
            $service->generatePayroll($employee, '2026-12');
            $this->fail('PayrollAlreadyExistsException tidak dilempar.');
        } catch (PayrollAlreadyExistsException $exception) {
            // Custom exception masih merupakan RuntimeException,
            // sehingga catch (RuntimeException) di controller tetap menangkapnya.
            $this->assertInstanceOf(RuntimeException::class, $exception);
            $this->assertSame(
                'Penggajian karyawan ini untuk periode tersebut sudah dibuat.',
                $exception->getMessage()
            );
        }
    }

    public function test_negative_net_salary_throws_negative_net_salary_exception(): void
    {
        $service = app(PayrollService::class);
        $employee = $this->makeEmployee(1000000);

        Deduction::create([
            'name' => 'Potongan Sangat Besar',
            'description' => 'Lebih besar dari gaji pokok',
            'amount' => 5000000,
            'type' => 'fixed',
            'is_active' => true,
        ]);

        try {
            $service->generatePayroll($employee, '2026-12');
            $this->fail('NegativeNetSalaryException tidak dilempar.');
        } catch (NegativeNetSalaryException $exception) {
            $this->assertInstanceOf(RuntimeException::class, $exception);
            $this->assertSame(
                'Gaji bersih tidak boleh bernilai negatif.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseMissing('payrolls', ['employee_id' => $employee->id]);
    }

    public function test_http_store_duplicate_payroll_shows_validation_error(): void
    {
        $admin = User::factory()->admin()->create();
        $employee = $this->makeEmployee();

        $this->actingAs($admin)
            ->from(route('admin.payrolls.create'))
            ->post(route('admin.payrolls.store'), [
                'employee_id' => $employee->id,
                'period' => '2026-12',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->from(route('admin.payrolls.create'))
            ->post(route('admin.payrolls.store'), [
                'employee_id' => $employee->id,
                'period' => '2026-12',
            ])
            ->assertRedirect(route('admin.payrolls.create'))
            ->assertSessionHasErrors(['employee_id']);
    }

    public function test_mark_as_paid_twice_still_throws_runtime_exception(): void
    {
        $service = app(PayrollService::class);
        $employee = $this->makeEmployee();

        $payroll = $service->generatePayroll($employee, '2026-12');
        $service->markAsPaid($payroll);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Penggajian ini sudah ditandai sebagai dibayar.');

        $service->markAsPaid($payroll->fresh());
    }
}