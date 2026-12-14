<?php

namespace App\Services;

use App\Exceptions\NegativeNetSalaryException;
use App\Exceptions\PayrollAlreadyExistsException;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PayrollService
{
    public function generatePayroll(Employee $employee, string $period): Payroll
    {
        return DB::transaction(function () use ($employee, $period) {

            // Periksa apakah penggajian untuk periode ini sudah ada
            $existingPayroll = Payroll::where('employee_id', $employee->id)
                ->where('period', $period)
                ->lockForUpdate()
                ->first();

            if ($existingPayroll) {
                throw new PayrollAlreadyExistsException();
            }

            // Ambil gaji pokok berdasarkan jabatan
            $positionSalary = (float) $employee->position->base_salary;

            // Buat objek berdasarkan jenis karyawan
            if ($employee->employment_type === 'permanent') {
                $employeeObject = new \App\Domain\Employees\PermanentEmployee(
                    $employee->name,
                    $positionSalary,
                    0
                );
            } else {
                $employeeObject = new \App\Domain\Employees\ContractEmployee(
                    $employee->name,
                    $positionSalary,
                    0
                );
            }

            // Hitung breakdown gaji melalui SalaryCalculator (menggunakan OOP classes)
            $calculator = new SalaryCalculator();
            $breakdown = $calculator->calculateBreakdown($employeeObject);

            $basicSalary = $breakdown['basic_salary'];
            $totalAllowances = $breakdown['total_allowances'];
            $totalDeductions = $breakdown['total_deductions'];
            $netSalary = $breakdown['net_salary'];

            if ($netSalary < 0) {
                throw new NegativeNetSalaryException();
            }

            // Simpan data penggajian
            $payroll = Payroll::create([
                'employee_id' => $employee->id,
                'period' => $period,
                'basic_salary' => $basicSalary,
                'total_allowances' => $totalAllowances,
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
                'status' => 'draft',
            ]);

            // Simpan rincian tunjangan
            foreach ($breakdown['allowance_details'] as $detail) {
                $payroll->details()->create([
                    'component_name' => $detail['name'],
                    'component_type' => 'allowance',
                    'amount' => $detail['amount'],
                    'description' => $detail['description'],
                ]);
            }

            // Simpan rincian potongan
            foreach ($breakdown['deduction_details'] as $detail) {
                $payroll->details()->create([
                    'component_name' => $detail['name'],
                    'component_type' => 'deduction',
                    'amount' => $detail['amount'],
                    'description' => $detail['description'],
                ]);
            }

            return $payroll;
        });
    }

    public function markAsPaid(Payroll $payroll, ?string $paymentDate = null): Payroll
    {
        if ($payroll->status === 'paid') {
            throw new RuntimeException('Penggajian ini sudah ditandai sebagai dibayar.');
        }

        return DB::transaction(function () use ($payroll, $paymentDate) {
            $payroll->update([
                'status' => 'paid',
                'payment_date' => $paymentDate ?? now()->toDateString(),
            ]);

            return $payroll->fresh();
        });
    }
}