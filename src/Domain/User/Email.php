<?php

declare(strict_types = 1);

namespace App\Domain\User;

use App\Domain\User\Exceptions\ValidationException;

final class Email
{
    public function __construct(
        private string $value
    )
    {
        $normalized = mb_strtolower(trim($value));

        if (!filter_var($normalized, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException([
                'email' => 'Invalid email format'
            ]);
        }

        $this->value = $normalized;
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->value;
    }
}