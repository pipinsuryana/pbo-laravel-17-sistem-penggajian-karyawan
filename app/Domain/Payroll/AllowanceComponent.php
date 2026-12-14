<?php

namespace App\Domain\Payroll;

final class AllowanceComponent extends SalaryComponent
{
    public function getComponentType(): string
    {
        return 'allowance';
    }

    public function getSignedAmount(float $basicSalary): float
    {
        return $this->calculateAmount($basicSalary);
    }
}
