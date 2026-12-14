<?php

namespace Tests\Unit;

use App\Domain\Employees\PermanentEmployee;
use App\Domain\Payroll\AllowanceComponent;
use App\Domain\Payroll\DeductionComponent;
use App\Domain\Positions\PositionInfo;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DomainSettersTest extends TestCase
{
    public function test_salary_component_setters_accept_valid_values(): void
    {
        $component = new AllowanceComponent('Tunjangan Makan', 500000, 'fixed', 'Harian');

        $component->setName('  Tunjangan Transport  ');
        $component->setRawAmount(750000);
        $component->setDescription(null);

        $this->assertSame('Tunjangan Transport', $component->getName());
        $this->assertSame(750000.0, $component->getRawAmount());
        $this->assertNull($component->getDescription());
        $this->assertSame(750000.0, $component->calculateAmount(4000000));
    }

    public function test_salary_component_set_name_rejects_empty(): void
    {
        $component = new DeductionComponent('BPJS', 5, 'percentage');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nama komponen gaji tidak boleh kosong.');

        $component->setName('   ');
    }

    public function test_salary_component_set_raw_amount_rejects_negative(): void
    {
        $component = new AllowanceComponent('Bonus', 100000);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nominal komponen gaji tidak boleh bernilai negatif.');

        $component->setRawAmount(-50000);
    }

    public function test_salary_component_set_raw_amount_rejects_percentage_over_100(): void
    {
        $component = new DeductionComponent('PPh', 5, 'percentage');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nilai persentase komponen gaji maksimal 100%.');

        $component->setRawAmount(150);
    }

    public function test_salary_component_set_calculation_type_rejects_unknown_type(): void
    {
        $component = new AllowanceComponent('Bonus', 100000);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Jenis perhitungan komponen harus fixed atau percentage.');

        $component->setCalculationType('harian');
    }

    public function test_salary_component_set_calculation_type_rejects_percentage_when_amount_over_100(): void
    {
        $component = new AllowanceComponent('Tunjangan Besar', 500000, 'fixed');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nilai persentase komponen gaji maksimal 100%.');

        $component->setCalculationType('percentage');
    }

    public function test_salary_component_can_switch_type_when_amount_within_limit(): void
    {
        $component = new DeductionComponent('Iuran', 5, 'fixed');

        $component->setCalculationType('percentage');

        $this->assertSame('percentage', $component->getCalculationType());
        $this->assertSame(200000.0, $component->calculateAmount(4000000));
    }

    public function test_position_info_setters_accept_valid_and_reject_invalid(): void
    {
        $position = new PositionInfo('Manager', 9000000);

        $position->setName('  Manager Keuangan  ');
        $position->setBaseSalary(9500000);

        $this->assertSame('Manager Keuangan', $position->getName());
        $this->assertSame(9500000.0, $position->getBaseSalary());

        try {
            $position->setName('   ');
            $this->fail('InvalidArgumentException tidak dilempar untuk nama kosong.');
        } catch (InvalidArgumentException $exception) {
            $this->assertSame('Nama jabatan tidak boleh kosong.', $exception->getMessage());
        }

        // Nilai sebelumnya tetap utuh setelah penolakan.
        $this->assertSame('Manager Keuangan', $position->getName());

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Gaji pokok jabatan tidak boleh bernilai negatif.');

        $position->setBaseSalary(-1000);
    }

    public function test_employee_setters_are_validated_and_affect_calculation(): void
    {
        $employee = new PermanentEmployee('Andi', 5000000, 500000);

        $employee->setName('  Andi Saputra  ');
        $employee->setBasicSalary(6000000);

        $this->assertSame('Andi Saputra', $employee->getName());
        $this->assertSame(6000000.0, $employee->getBasicSalary());
        $this->assertSame(6500000.0, $employee->calculateSalary());
    }

    public function test_employee_set_name_rejects_empty(): void
    {
        $employee = new PermanentEmployee('Andi', 5000000, 500000);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nama karyawan tidak boleh kosong.');

        $employee->setName('   ');
    }

    public function test_employee_set_basic_salary_rejects_negative(): void
    {
        $employee = new PermanentEmployee('Andi', 5000000, 500000);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Gaji pokok karyawan tidak boleh bernilai negatif.');

        $employee->setBasicSalary(-1);
    }
}