<?php

namespace App\Domain\Employees;

final class ContractEmployee extends Employee
{
    private float $contractBonus;

    public function __construct(
        string $name,
        float $basicSalary,
        float $contractBonus
    ) {
        parent::__construct($name, $basicSalary);
        $this->contractBonus = $contractBonus;
    }

    public function calculateSalary(): float
    {
        return $this->basicSalary + $this->contractBonus;
    }
}