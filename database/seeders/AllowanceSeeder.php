<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Allowance;

class AllowanceSeeder extends Seeder
{
    public function run(): void
    {
        Allowance::insert([
            [
                'name' => 'Tunjangan Transportasi',
                'description' => 'Tunjangan biaya transportasi karyawan',
                'amount' => 300000,
                'type' => 'fixed',
                'is_active' => true,
            ],
            [
                'name' => 'Tunjangan Makan',
                'description' => 'Tunjangan makan bulanan',
                'amount' => 500000,
                'type' => 'fixed',
                'is_active' => true,
            ],
            [
                'name' => 'Tunjangan Kehadiran',
                'description' => 'Tunjangan kehadiran karyawan',
                'amount' => 200000,
                'type' => 'fixed',
                'is_active' => true,
            ],
        ]);
    }
}
