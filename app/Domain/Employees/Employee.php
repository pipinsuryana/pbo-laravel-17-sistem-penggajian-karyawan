<?php

namespace App\Domain\Employees;

abstract class Employee
{
    protected string $name;
    protected float $basicSalary;

    public function __construct(string $name, float $basicSalary)
    {
        $this->name = $name;
        $this->basicSalary = $basicSalary;
    }

    abstract public function calculateSalary(): float;

    public function getName(): string
    {
        return $this->name;
    }

    public function getBasicSalary(): float
    {
        return $this->basicSalary;
    }

    public function setName(string $name): void
    {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new \InvalidArgumentException('Nama karyawan tidak boleh kosong.');
        }

        $this->name = $trimmedName;
    }

    public function setBasicSalary(float $basicSalary): void
    {
        if ($basicSalary < 0) {
            throw new \InvalidArgumentException('Gaji pokok karyawan tidak boleh bernilai negatif.');
        }

        $this->basicSalary = round($basicSalary, 2);
    }
}
