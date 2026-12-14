<?php

namespace Tests\Unit;

use App\Domain\Employees\ContractEmployee;
use App\Domain\Employees\PermanentEmployee;
use App\Services\SalaryCalculator;
use PHPUnit\Framework\TestCase;

class FormatsCurrencyTest extends TestCase
{
    public function test_instance_method_formats_rupiah_via_trait(): void
    {
        $calculator = new SalaryCalculator();

        $this->assertSame('Rp 5.000.000', $calculator->formatRupiah(5000000));
        $this->assertSame('Rp 1.500.000', $calculator->formatRupiah(1500000));
        $this->assertSame('Rp 0', $calculator->formatRupiah(0));
    }

    public function test_static_method_formats_rupiah(): void
    {
        $this->assertSame('Rp 8.000.000', SalaryCalculator::formatRupiahStatic(8000000));
        $this->assertSame('Rp 250.000', SalaryCalculator::formatRupiahStatic(250000));
        $this->assertSame('Rp 0', SalaryCalculator::formatRupiahStatic(0));
    }

    public function test_static_method_rounds_to_no_decimals(): void
    {
        $this->assertSame('Rp 1.234.568', SalaryCalculator::formatRupiahStatic(1234567.89));
    }

    public function test_salary_calculation_is_unchanged(): void
    {
        $calculator = new SalaryCalculator();

        $permanent = new PermanentEmployee('Andi', 5000000, 500000);
        $contract = new ContractEmployee('Siti', 5000000, 300000);

        $this->assertSame(5500000.0, $calculator->calculate($permanent));
        $this->assertSame(5300000.0, $calculator->calculate($contract));
    }

    public function test_leaf_classes_are_final(): void
    {
        $this->assertTrue((new \ReflectionClass(PermanentEmployee::class))->isFinal());
        $this->assertTrue((new \ReflectionClass(ContractEmployee::class))->isFinal());
        $this->assertTrue((new \ReflectionClass(SalaryCalculator::class))->isFinal());
    }
}