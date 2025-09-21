<?php

declare(strict_types = 1);

namespace App\Domain\User;

interface UserRepositoryInterface
{
    /**
     * @param User $user
     * @return User
     */
    public function save(User $user): User;

    /**
     * @param User $user
     * @return bool
     */
    public function delete(User $user): bool;

    /**
     * @param Email $email
     * @return User|null
     */
    public function findByEmail(Email $email): ?User;

    /**
     * @param int $id
     * @return User|null
     */
    public function findById(int $id): ?User;
}