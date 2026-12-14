<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deduction;

class DeductionSeeder extends Seeder
{
    public function run(): void
    {
        Deduction::insert([
            [
                'name' => 'Potongan BPJS',
                'description' => 'Potongan iuran BPJS karyawan',
                'amount' => 150000,
                'type' => 'fixed',
                'is_active' => true,
            ],
            [
                'name' => 'Potongan Keterlambatan',
                'description' => 'Potongan akibat keterlambatan kerja',
                'amount' => 50000,
                'type' => 'fixed',
                'is_active' => true,
            ],
            [
                'name' => 'Potongan Kasbon',
                'description' => 'Potongan pembayaran kasbon karyawan',
                'amount' => 100000,
                'type' => 'fixed',
                'is_active' => true,
            ],
        ]);
    }
}
