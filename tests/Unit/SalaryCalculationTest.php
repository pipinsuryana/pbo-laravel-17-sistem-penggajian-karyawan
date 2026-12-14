<?php

namespace Tests\Unit;

use App\Domain\Employees\ContractEmployee;
use App\Domain\Employees\Employee;
use App\Domain\Employees\PermanentEmployee;
use App\Domain\Payroll\AllowanceComponent;
use App\Domain\Payroll\DeductionComponent;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SalaryCalculationTest extends TestCase
{
    private function salaryOf(Employee $employee): float
    {
        return $employee->calculateSalary();
    }

    public function test_permanent_employee_salary_is_basic_plus_allowance(): void
    {
        $employee = new PermanentEmployee('Andi', 5000000, 500000);

        $this->assertSame(5500000.0, $employee->calculateSalary());
    }

    public function test_permanent_employee_with_zero_allowance(): void
    {
        $employee = new PermanentEmployee('Andi', 5000000, 0);

        $this->assertSame(5000000.0, $employee->calculateSalary());
    }

    public function test_contract_employee_salary_is_basic_plus_bonus(): void
    {
        $employee = new ContractEmployee('Siti', 4000000, 300000);

        $this->assertSame(4300000.0, $employee->calculateSalary());
    }

    public function test_contract_employee_with_zero_bonus(): void
    {
        $employee = new ContractEmployee('Siti', 4000000, 0);

        $this->assertSame(4000000.0, $employee->calculateSalary());
    }

    public function test_polymorphism_same_method_different_behavior_per_type(): void
    {
        $permanent = new PermanentEmployee('Tetap', 5000000, 1000000);
        $contract = new ContractEmployee('Kontrak', 5000000, 250000);

        $this->assertSame(6000000.0, $this->salaryOf($permanent));
        $this->assertSame(5250000.0, $this->salaryOf($contract));
    }

    public function test_fixed_allowance_ignores_basic_salary(): void
    {
        $component = new AllowanceComponent('Tunjangan Makan', 500000, 'fixed');

        $this->assertSame(500000.0, $component->calculateAmount(4000000));
        $this->assertSame(500000.0, $component->calculateAmount(9000000));
    }

    public function test_percentage_allowance_is_based_on_basic_salary(): void
    {
        $component = new AllowanceComponent('Tunjangan Jabatan', 10, 'percentage');

        $this->assertSame(400000.0, $component->calculateAmount(4000000));
    }

    public function test_percentage_deduction_is_based_on_basic_salary(): void
    {
        $component = new DeductionComponent('BPJS Kesehatan', 2.5, 'percentage');

        $this->assertSame(100000.0, $component->calculateAmount(4000000));
    }

    public function test_calculate_amount_rounds_to_two_decimals(): void
    {
        $component = new AllowanceComponent('Komisi', 1500.567, 'fixed');

        $this->assertSame(1500.57, $component->getRawAmount());
        $this->assertSame(1500.57, $component->calculateAmount(4000000));
    }

    public function test_allowance_signed_amount_is_positive_and_deduction_is_negative(): void
    {
        $allowance = new AllowanceComponent('Bonus', 500000, 'fixed');
        $deduction = new DeductionComponent('Kasbon', 200000, 'fixed');

        $this->assertSame(500000.0, $allowance->getSignedAmount(4000000));
        $this->assertSame(-200000.0, $deduction->getSignedAmount(4000000));
    }

    public function test_component_types_are_reported_correctly(): void
    {
        $allowance = new AllowanceComponent('Bonus', 500000);
        $deduction = new DeductionComponent('Kasbon', 200000);

        $this->assertSame('allowance', $allowance->getComponentType());
        $this->assertSame('deduction', $deduction->getComponentType());
    }

    public function test_component_description_defaults_to_null(): void
    {
        $component = new AllowanceComponent('Bonus', 500000);

        $this->assertNull($component->getDescription());
        $this->assertSame('fixed', $component->getCalculationType());
    }

    public function test_calculate_amount_rejects_negative_basic_salary(): void
    {
        $component = new AllowanceComponent('Bonus', 500000);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Gaji pokok untuk perhitungan komponen tidak boleh negatif.');

        $component->calculateAmount(-1);
    }

    public function test_constructor_rejects_empty_name(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nama komponen gaji tidak boleh kosong.');

        new AllowanceComponent('   ', 500000);
    }

    public function test_constructor_rejects_unknown_calculation_type(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Jenis perhitungan komponen harus fixed atau percentage.');

        new DeductionComponent('Kasbon', 200000, 'harian');
    }

    public function test_constructor_rejects_negative_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nominal komponen gaji tidak boleh bernilai negatif.');

        new AllowanceComponent('Bonus', -1000);
    }

    public function test_constructor_rejects_percentage_over_100(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nilai persentase komponen gaji maksimal 100%.');

        new DeductionComponent('PPh', 150, 'percentage');
    }
}