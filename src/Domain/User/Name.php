<?php

declare(strict_types = 1);

namespace App\Domain\User;

use App\Domain\User\Exceptions\ValidationException;

final class Name
{
    public function __construct(
        private string $value
    )
    {
        $normalized = trim($value);

        if (empty($normalized) || mb_strlen($normalized) > 255) {
            throw new ValidationException([
                'name' => 'Name must be 1..255 characters'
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