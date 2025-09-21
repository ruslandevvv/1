<?php

declare(strict_types = 1);

namespace App\Infrastructure\Persistence\Mappers;

use App\Domain\User\Email;
use App\Domain\User\Exceptions\ValidationException;
use App\Domain\User\Password;
use App\Domain\User\User;
use App\Domain\User\Name;
use App\Infrastructure\Persistence\Exceptions\DatabaseException;
use DateTimeImmutable;

final class UserRowMapper
{
    /**
     * @param array $data
     * @return User
     * @throws DatabaseException
     * @throws ValidationException
     */
    public function map(array $data): User
    {
        return User::reconstitute(
            $data['id'],
            new Name($data['name']),
            new Email($data['email']),
            Password::fromHash((string)$data['password']),
            ($data['created_at'])->format('Y-m-d H:i:s')
        );
    }
}


