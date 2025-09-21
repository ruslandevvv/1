<?php

declare(strict_types = 1);

namespace App\Infrastructure\Mail;

use App\Domain\User\User;
use App\Shared\Services\BaseService;
use App\Shared\Logger\LoggerInterface;

final class EmailService extends BaseService implements EmailServiceInterface
{
    public function __construct(
        private LoggerInterface $logger,
        private readonly string $fromEmail = 'noreply@example.com',
        private readonly string $welcomeSubject = 'Welcome!',
        private readonly string $welcomeTemplate = 'Thanks for signing up, %s!',
    ) { }

    public function sendWelcomeEmail(User $user): void
    {
        $message = sprintf($this->welcomeTemplate, $user->getName()->value());

        $headers = "From: {$this->fromEmail}\r\nContent-Type: text/plain; charset=UTF-8";

        $success = mail(
            $user->getEmail()->value(),
            $this->welcomeSubject,
            $message,
            $headers
        );

        if (!$success) {
            $this->logger->error('Failed to send welcome email', [
                'userId' => $user->getId(),
                'email' => $user->getEmail()->value(),
                'name' => $user->getName()->value(),
            ]);
        } else {
            $this->logger->info('Welcome email sent', [
                'userId' => $user->getId(),
                'email' => $user->getEmail()->value(),
                'name' => $user->getName()->value(),
            ]);
        }
    }
}