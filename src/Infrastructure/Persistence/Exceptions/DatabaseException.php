<?php

declare(strict_types = 1);

namespace App\Infrastructure\Persistence\Exceptions;

class DatabaseException extends InfrastructureException
{
    public function __construct(
        string $message,
        public readonly ?int $driverCode = null,
        ?\Throwable $previous = null
    )
    {
        parent::__construct($message, $driverCode ?? 0, $previous);
    }
}