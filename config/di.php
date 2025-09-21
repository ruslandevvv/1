<?php

declare(strict_types = 1);

use App\Infrastructure\Persistence\Mappers\UserRowMapper;
use App\Shared\DI\Container;
use App\Shared\Logger\FileLogger;
use App\Shared\Logger\LoggerInterface;
use App\Infrastructure\Persistence\PDOConnection;
use App\Infrastructure\Persistence\DatabaseConnection;
use App\Infrastructure\Persistence\DatabaseUserRepository;
use App\Domain\User\UserRepositoryInterface;
use App\Infrastructure\Security\BcryptPasswordHashes;
use App\Domain\User\PasswordHashesInterface;
use App\Shared\Queue\QueueInterface;
use App\Shared\Queue\FileQueue;
use App\Application\User\WelcomeEmailNotifierInterface;
use App\Application\User\QueueWelcomeEmailNotifier;
use App\Infrastructure\Mail\EmailServiceInterface;
use App\Infrastructure\Mail\QueuedEmailService;
use App\Infrastructure\Mail\EmailService;
use App\Application\User\UserRegistrationService;
use App\Application\User\UserManagementService;
use DateTimeImmutable;

return static function (Container $c): void {
    $c->set(LoggerInterface::class, function () {
        $logger = new FileLogger();
        $logger->setDirectory(__DIR__ . '/../var/log');
        $logger->setFilename('app.log');
        return $logger;
    });

    $c->set(DatabaseConnection::class, function () {
        $dsn  = getenv('DB_DSN') ?: ('sqlite:' . __DIR__ . '/../var/app.sqlite');
        $user = getenv('DB_USER') ?: null;
        $pass = getenv('DB_PASS') ?: null;
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return new PDOConnection($pdo);
    });

    $c->set(UserRepositoryInterface::class, function (Container $c) {
        return new DatabaseUserRepository(
            $c->get(DatabaseConnection::class),
            new UserRowMapper()
        );
    });

    $c->set(PasswordHashesInterface::class, fn () => new BcryptPasswordHashes());

    $c->set(QueueInterface::class, function (Container $c) {
        return new FileQueue(__DIR__ . '/../var/queue', $c->get(LoggerInterface::class));
    });

    $c->set(EmailServiceInterface::class, function (Container $c) {
        return new QueuedEmailService($c->get(QueueInterface::class));
    });

    $c->set(WelcomeEmailNotifierInterface::class, function (Container $c) {
        return new QueueWelcomeEmailNotifier(
            $c->get(QueueInterface::class),
            $c->get(LoggerInterface::class)
        );
    });

    $c->set(UserRegistrationService::class, function (Container $c) {
        return new UserRegistrationService(
            $c->get(UserRepositoryInterface::class),
            $c->get(WelcomeEmailNotifierInterface::class),
            $c->get(PasswordHashesInterface::class),
            new DateTimeImmutable(),
        );
    });

    $c->set(UserManagementService::class, function (Container $c) {
        return new UserManagementService(
            $c->get(UserRepositoryInterface::class)
        );
    });

    $c->set(EmailService::class, function (Container $c) {
        return new EmailService($c->get(LoggerInterface::class));
    });
};


