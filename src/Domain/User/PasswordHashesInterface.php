<?php

declare(strict_types = 1);

namespace App\Domain\User;

interface PasswordHashesInterface
{
    /**
     * @param string $plain
     * @return string
     */
    public function hash(string $plain): string;

    /**
     * @param string $plain
     * @param string $hash
     * @return bool
     */
    public function verify(string $plain, string $hash): bool;
}