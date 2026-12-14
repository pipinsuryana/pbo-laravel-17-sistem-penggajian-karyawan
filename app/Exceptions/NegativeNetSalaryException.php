<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

final class NegativeNetSalaryException extends RuntimeException
{
    public function __construct(
        string $message = 'Gaji bersih tidak boleh bernilai negatif.',
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}