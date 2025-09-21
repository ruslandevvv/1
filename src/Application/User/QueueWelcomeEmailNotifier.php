<?php

declare(strict_types = 1);

namespace App\Application\User;

use App\Domain\User\User;
use App\Shared\Logger\LoggerInterface;
use App\Shared\Queue\QueueInterface;

final class QueueWelcomeEmailNotifier implements WelcomeEmailNotifierInterface
{
    private const TOPIC = 'welcome-email';

    public function __construct(
        private QueueInterface $queue,
        private LoggerInterface $logger
    ) { }

    /**
     * @param User $user
     * @return void
     */
    public function notify(User $user): void
    {
        try {
            $this->queue->publish(self::TOPIC, [
                'userId' => $user->getId(),
                'email' => $user->getEmail()->value(),
                'name' => $user->getName()->value(),
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('Failed to enqueue welcome email', [
                'userId' => $user->getId(),
                'email' => $user->getEmail()->value(),
                'name' => $user->getName()->value(),
                'error' => $e->getMessage()
            ]);
        }
    }
}


