<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

final class PayrollAlreadyExistsException extends RuntimeException
{
    public function __construct(
        string $message = 'Penggajian karyawan ini untuk periode tersebut sudah dibuat.',
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}