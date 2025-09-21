<?php

declare(strict_types = 1);

namespace App\Domain\User;

use App\Domain\User\Exceptions\ValidationException;

final class Password
{
    private function __construct(
        private string $hash
    )
    { }

    /**
     * @param string $hash
     * @return self
     */
    public static function fromHash(string $hash): self
    {
        if (empty($hash)) {
            throw new ValidationException([
                'password' => 'Password hash cannot be empty'
            ]);
        }

        return new self($hash);
    }

    /**
     * @param string $plain
     * @param PasswordHashesInterface $hashes
     * @return self
     */
    public static function hashWith(string $plain, PasswordHashesInterface $hashes): self
    {
        $trimmedPlain = trim($plain);

        if (mb_strlen($trimmedPlain) < 12) {
            throw new ValidationException([
                'password' => 'Password must be at least 8 characters'
            ]);
        }

        return new self($hashes->hash($plain));
    }

    /**
     * @return string
     */
    public function getHash(): string
    {
        return $this->hash;
    }

    /**
     * @param string $plain
     * @param PasswordHashesInterface $hashes
     * @return bool
     */
    public function verify(string $plain, PasswordHashesInterface $hashes): bool
    {
        return $hashes->verify($plain, $this->hash);
    }
}