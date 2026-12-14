<?php

namespace App\Domain\Payroll;

use App\Interfaces\SalaryComponentInterface;
use InvalidArgumentException;

abstract class SalaryComponent implements SalaryComponentInterface
{
    private string $name;

    private float $rawAmount;

    private string $calculationType;

    private ?string $description;

    public function __construct(
        string $name,
        float $rawAmount,
        string $calculationType = 'fixed',
        ?string $description = null
    ) {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException('Nama komponen gaji tidak boleh kosong.');
        }

        if (! in_array($calculationType, ['fixed', 'percentage'], true)) {
            throw new InvalidArgumentException('Jenis perhitungan komponen harus fixed atau percentage.');
        }

        if ($rawAmount < 0) {
            throw new InvalidArgumentException('Nominal komponen gaji tidak boleh bernilai negatif.');
        }

        if ($calculationType === 'percentage' && $rawAmount > 100) {
            throw new InvalidArgumentException('Nilai persentase komponen gaji maksimal 100%.');
        }

        $this->name = $trimmedName;
        $this->rawAmount = round($rawAmount, 2);
        $this->calculationType = $calculationType;
        $this->description = $description;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCalculationType(): string
    {
        return $this->calculationType;
    }

    public function getRawAmount(): float
    {
        return $this->rawAmount;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setName(string $name): void
    {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException('Nama komponen gaji tidak boleh kosong.');
        }

        $this->name = $trimmedName;
    }

    public function setRawAmount(float $rawAmount): void
    {
        if ($rawAmount < 0) {
            throw new InvalidArgumentException('Nominal komponen gaji tidak boleh bernilai negatif.');
        }

        if ($this->calculationType === 'percentage' && $rawAmount > 100) {
            throw new InvalidArgumentException('Nilai persentase komponen gaji maksimal 100%.');
        }

        $this->rawAmount = round($rawAmount, 2);
    }

    public function setCalculationType(string $calculationType): void
    {
        if (! in_array($calculationType, ['fixed', 'percentage'], true)) {
            throw new InvalidArgumentException('Jenis perhitungan komponen harus fixed atau percentage.');
        }

        if ($calculationType === 'percentage' && $this->rawAmount > 100) {
            throw new InvalidArgumentException('Nilai persentase komponen gaji maksimal 100%.');
        }

        $this->calculationType = $calculationType;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function calculateAmount(float $basicSalary): float
    {
        if ($basicSalary < 0) {
            throw new InvalidArgumentException('Gaji pokok untuk perhitungan komponen tidak boleh negatif.');
        }

        if ($this->calculationType === 'percentage') {
            return round($basicSalary * ($this->rawAmount / 100), 2);
        }

        return $this->rawAmount;
    }

    abstract public function getComponentType(): string;

    abstract public function getSignedAmount(float $basicSalary): float;
}
