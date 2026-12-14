<?php

namespace App\Domain\Payroll;

final class DeductionComponent extends SalaryComponent
{
    public function getComponentType(): string
    {
        return 'deduction';
    }

    public function getSignedAmount(float $basicSalary): float
    {
        return -$this->calculateAmount($basicSalary);
    }
}
