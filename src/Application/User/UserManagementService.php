<?php

declare(strict_types = 1);

namespace App\Application\User;

use App\Domain\User\Exceptions\ValidationException;
use App\Domain\User\UserRepositoryInterface;
use App\Domain\User\Exceptions\UserNofFoundException;
use App\Domain\User\Email;
use App\Shared\Services\BaseService;

final class UserManagementService extends BaseService
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) { }

    /**
     * @param string $email
     * @return void
     * @throws ValidationException|UserNofFoundException
     */
    public function deleteUserByEmail(string $email): void
    {
        $user = $this->userRepository->findByEmail(new Email($email));

        if (empty($user)) {
            throw new UserNofFoundException('User not found');
        }

        $this->userRepository->delete($user);
    }
}