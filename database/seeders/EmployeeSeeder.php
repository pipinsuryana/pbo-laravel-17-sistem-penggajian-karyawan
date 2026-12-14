<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::insert([
            [
                'position_id' => 1,
                'employee_number' => 'EMP001',
                'name' => 'Andi Saputra',
                'email' => 'andi@gmail.com',
                'phone' => '081234567801',
                'address' => 'Pringsewu',
                'employment_type' => 'permanent',
                'hire_date' => '2024-01-10',
                'bank_account' => '1234567890',
                'status' => 'active',
            ],
            [
                'position_id' => 2,
                'employee_number' => 'EMP002',
                'name' => 'Siti Aminah',
                'email' => 'siti@gmail.com',
                'phone' => '081234567802',
                'address' => 'Bandar Lampung',
                'employment_type' => 'contract',
                'hire_date' => '2025-03-15',
                'bank_account' => '1234567891',
                'status' => 'active',
            ],
            [
                'position_id' => 3,
                'employee_number' => 'EMP003',
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'phone' => '081234567803',
                'address' => 'Pringsewu',
                'employment_type' => 'permanent',
                'hire_date' => '2023-06-20',
                'bank_account' => '1234567892',
                'status' => 'active',
            ],
        ]);
    }
}
