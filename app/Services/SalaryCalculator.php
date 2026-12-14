<?php

namespace App\Services;

use App\Interfaces\SalaryCalculatorInterface;
use App\Domain\Employees\Employee;
use App\Domain\Payroll\AllowanceComponent;
use App\Domain\Payroll\DeductionComponent;
use App\Models\Allowance;
use App\Models\Deduction;
use App\Traits\FormatsCurrency;

final class SalaryCalculator implements SalaryCalculatorInterface
{
    use FormatsCurrency;
    public function calculate(Employee $employee): float
    {
        return $employee->calculateSalary();
    }

    public function calculateBreakdown(Employee $employee): array
    {
        $basicSalary = $this->calculate($employee);

        $allowances = Allowance::where('is_active', true)->get();
        $deductions = Deduction::where('is_active', true)->get();

        $allowanceComponents = $allowances->map(function ($allowance) {
            return new AllowanceComponent(
                $allowance->name,
                (float) $allowance->amount,
                $allowance->type,
                $allowance->description
            );
        });

        $deductionComponents = $deductions->map(function ($deduction) {
            return new DeductionComponent(
                $deduction->name,
                (float) $deduction->amount,
                $deduction->type,
                $deduction->description
            );
        });

        $totalAllowances = $allowanceComponents->sum(fn ($component) => $component->calculateAmount($basicSalary));
        $totalDeductions = $deductionComponents->sum(fn ($component) => abs($component->getSignedAmount($basicSalary)));

        $netSalary = $basicSalary + $totalAllowances - $totalDeductions;

        return [
            'basic_salary' => round($basicSalary, 2),
            'total_allowances' => round($totalAllowances, 2),
            'total_deductions' => round($totalDeductions, 2),
            'net_salary' => round($netSalary, 2),
            'allowance_details' => $allowanceComponents->map(fn ($c) => [
                'name' => $c->getName(),
                'type' => $c->getCalculationType(),
                'amount' => $c->calculateAmount($basicSalary),
                'description' => $c->getDescription(),
            ])->toArray(),
            'deduction_details' => $deductionComponents->map(fn ($c) => [
                'name' => $c->getName(),
                'type' => $c->getCalculationType(),
                'amount' => abs($c->getSignedAmount($basicSalary)),
                'description' => $c->getDescription(),
            ])->toArray(),
        ];
    }
}