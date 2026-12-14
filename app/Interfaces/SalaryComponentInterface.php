<?php

namespace App\Interfaces;

interface SalaryComponentInterface
{
    public function getName(): string;

    public function getCalculationType(): string;

    public function getComponentType(): string;

    public function getRawAmount(): float;

    public function getDescription(): ?string;

    public function calculateAmount(float $basicSalary): float;

    public function getSignedAmount(float $basicSalary): float;
}
