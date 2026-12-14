<?php

namespace App\Domain\Positions;

use InvalidArgumentException;

/**
 * Representasi jabatan yang berasosiasi dengan objek Employee.
 */
final class PositionInfo
{
    private string $name;

    private float $baseSalary;

    public function __construct(string $name, float $baseSalary)
    {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException('Nama jabatan tidak boleh kosong.');
        }

        if ($baseSalary < 0) {
            throw new InvalidArgumentException('Gaji pokok jabatan tidak boleh bernilai negatif.');
        }

        $this->name = $trimmedName;
        $this->baseSalary = round($baseSalary, 2);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBaseSalary(): float
    {
        return $this->baseSalary;
    }

    public function setName(string $name): void
    {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException('Nama jabatan tidak boleh kosong.');
        }

        $this->name = $trimmedName;
    }

    public function setBaseSalary(float $baseSalary): void
    {
        if ($baseSalary < 0) {
            throw new InvalidArgumentException('Gaji pokok jabatan tidak boleh bernilai negatif.');
        }

        $this->baseSalary = round($baseSalary, 2);
    }
}
