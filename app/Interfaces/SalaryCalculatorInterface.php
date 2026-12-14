<?php

namespace App\Interfaces;

use App\Domain\Employees\Employee;

interface SalaryCalculatorInterface
{
    public function calculate(Employee $employee): float;

    /**
     * @return array{basic_salary: float, total_allowances: float, total_deductions: float, net_salary: float}
     */
    public function calculateBreakdown(Employee $employee): array;
}
