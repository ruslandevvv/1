<?php

declare(strict_types = 1);

namespace App\Application\User;

use App\Domain\User\Exceptions\UserAlreadyExistsException;
use App\Domain\User\Exceptions\ValidationException;
use App\Domain\User\Name;
use App\Domain\User\UserRepositoryInterface;
use App\Domain\User\User;
use App\Domain\User\Email;
use App\Domain\User\Password;
use App\Domain\User\PasswordHashesInterface;
use App\Shared\Services\BaseService;
use DateTimeImmutable;

final class UserRegistrationService extends BaseService
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private WelcomeEmailNotifierInterface $welcomeEmailNotifier,
        private PasswordHashesInterface $passwordHashes,
        private DateTimeImmutable $createdAt,
    ) { }

    /**
     * @param string $name
     * @param string $email
     * @param string $password
     * @return User
     * @throws ValidationException|UserAlreadyExistsException
     */
    public function register(string $name, string $email, string $password): User
    {
        $user = $this->userRepository->findByEmail(new Email($email));

        if (!empty($user)) {
            throw new UserAlreadyExistsException('User with this email already exists');
        }

        $user = User::new(
            new Name($name),
            new Email($email),
            Password::hashWith($password, $this->passwordHashes)
        );

        $user = $this->userRepository->save($user);

        try {
            $this->welcomeEmailNotifier->notify($user);
        } catch (\Throwable $e) {
            $this->logger->error('Welcome email failed', [
                'userId' => $user->getId(),
                'email' => $user->getEmail()->value(),
                'name' => $user->getName()->value(),
                'error' => $e->getMessage()
            ]);
        }

        return $user;
    }
}