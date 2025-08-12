<?php

namespace SynergyWholesale\Exceptions;

use Throwable;

class ApiException extends \RuntimeException
{
    public function __construct(string $message = "API Error", int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
