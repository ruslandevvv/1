<?php

declare(strict_types = 1);

namespace App\Infrastructure\Mail;

use App\Domain\User\User;
use App\Shared\Queue\QueueInterface;

final class QueuedEmailService implements EmailServiceInterface
{
    private const TOPIC_WELCOME = 'welcome-email';

    public function __construct(
        private QueueInterface $queue
    ) { }

    public function sendWelcomeEmail(User $user): void
    {
        $this->queue->publish(self::TOPIC_WELCOME, [
            'userId' => $user->getId(),
            'email' => $user->getEmail()->value(),
            'name'  => $user->getName()->value(),
        ]);
    }
}


