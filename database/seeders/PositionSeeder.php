<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        Position::insert([
            [
                'name' => 'Manager',
                'description' => 'Mengelola operasional perusahaan',
                'base_salary' => 8000000,
            ],
            [
                'name' => 'Staff Administrasi',
                'description' => 'Mengelola administrasi perusahaan',
                'base_salary' => 5000000,
            ],
            [
                'name' => 'Staff Keuangan',
                'description' => 'Mengelola keuangan perusahaan',
                'base_salary' => 5500000,
            ],
            [
                'name' => 'IT Support',
                'description' => 'Menangani kebutuhan teknologi informasi',
                'base_salary' => 6000000,
            ],
        ]);
    }
}
