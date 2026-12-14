<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Payroll;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();

        foreach ($employees as $employee) {
            $basicSalary = (float) $employee->position->base_salary;

            $allowance = $employee->employment_type === 'permanent'
                ? 500000
                : 300000;

            $deduction = 150000;

            $netSalary = $basicSalary + $allowance - $deduction;

            Payroll::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'period' => '2026-12',
                ],
                [
                    'basic_salary' => $basicSalary,
                    'total_allowances' => $allowance,
                    'total_deductions' => $deduction,
                    'net_salary' => $netSalary,
                    'payment_date' => null,
                    'status' => 'draft',
                ]
            );
        }
    }
}
