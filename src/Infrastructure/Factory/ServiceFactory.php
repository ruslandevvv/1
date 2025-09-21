<?php

namespace App\Infrastructure\Factory;

use App\Application\User\UserManagementService;
use App\Application\User\UserRegistrationService;
use App\Domain\User\UserRepository;
use App\Infrastructure\Mail\EmailService;
use App\Infrastructure\Mail\MailEmailService;
use App\Infrastructure\Persistence\DatabaseUserRepository;
use App\Infrastructure\Persistence\PDOConnection;
use App\Infrastructure\Security\Argon2IdPasswordHasher;
use App\Shared\Clock;
use App\Shared\Logger;
use App\Shared\SimpleLogger;
use App\Shared\SystemClock;

final class ServiceFactory
{
    public function __construct(
        private \PDO $pdo,
        private EmailService $emailService,
        private \App\Domain\User\PasswordHasher $hasher,
        private Clock $clock,
        private Logger $logger
    ) {}

    public function createUserRegistrationService(): UserRegistrationService
    {
        return new UserRegistrationService(
            $this->createUserRepository(),
            $this->emailService,
            $this->hasher,
            $this->clock,
            $this->logger
        );
    }

    public function createUserManagementService(): UserManagementService
    {
        return new UserManagementService($this->createUserRepository());
    }

    public function createUserRepository(): UserRepository
    {
        return new DatabaseUserRepository(new PDOConnection($this->pdo));
    }

    public static function default(): self
    {
        $dsn = getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=database;charset=utf8mb4';
        $user = getenv('DB_USER') ?: 'user';
        $pass = getenv('DB_PASSWORD') ?: 'password';

        $pdo = new \PDO($dsn, $user, $pass, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $logger = new SimpleLogger();
        $emailService = new MailEmailService(
            fromEmail: getenv('MAIL_FROM') ?: 'noreply@example.com',
            logger: $logger
        );
        $hasher = new Argon2IdPasswordHasher();
        $clock = new SystemClock();

        return new self($pdo, $emailService, $hasher, $clock, $logger);
    }
}