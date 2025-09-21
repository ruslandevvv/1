<?php

declare(strict_types = 1);

namespace App\Infrastructure\Security;

use App\Domain\User\PasswordHashesInterface;

final class Argon2IdPasswordHashes implements PasswordHashesInterface
{
    /**
     * @param string $plain
     * @return string
     */
    public function hash(string $plain): string
    {
        return password_hash($plain, PASSWORD_ARGON2ID);
    }


    /**
     * @param string $plain
     * @param string $hash
     * @return bool
     */
    public function verify(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }
}