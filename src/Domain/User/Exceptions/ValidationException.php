<?php

declare(strict_types = 1);

namespace App\Domain\User\Exceptions;

final class ValidationException extends DomainException
{
    /**
     * @param array<string,string> $errors
     */
    public function __construct
    (
        private readonly array $errors
    )
    {
        parent::__construct('Validation failed');
    }

    /** @return array<string,string> */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /** @return string[] */
    public function getMessages(): array
    {
        return array_values($this->errors);
    }
}