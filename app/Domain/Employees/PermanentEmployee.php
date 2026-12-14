<?php

namespace App\Domain\Employees;

final class PermanentEmployee extends Employee
{
    private float $allowance;

    public function __construct(
        string $name,
        float $basicSalary,
        float $allowance
    ) {
        parent::__construct($name, $basicSalary);
        $this->allowance = $allowance;
    }

    public function calculateSalary(): float
    {
        return $this->basicSalary + $this->allowance;
    }
}