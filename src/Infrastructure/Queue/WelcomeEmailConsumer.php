<?php

declare(strict_types = 1);

namespace App\Infrastructure\Queue;

use App\Domain\User\UserRepositoryInterface;
use App\Infrastructure\Mail\EmailServiceInterface;
use App\Shared\Logger\LoggerInterface;

final class WelcomeEmailConsumer
{
    public function __construct(
        private string $queueDirectory,
        private EmailServiceInterface $emailService,
        private UserRepositoryInterface $userRepository,
        private LoggerInterface $logger
    ) { }

    /**
     * Метод для вызова по крону/воркеру или запуска в демоне, для разбора заданий в очереде по отправке письма
     *
     * @return void
     */
    public function runOnce(): void
    {
        $dir = rtrim($this->queueDirectory, "\\/");

        if (!is_dir($dir)) {
            return;
        }

        $files = glob($dir . DIRECTORY_SEPARATOR . 'welcome-email_*.json');

        if (!$files) {
            return;
        }

        foreach ($files as $file) {
            $this->processFile($file);
        }
    }

    /**
     * @param string $filePath
     * @return void
     */
    private function processFile(string $filePath): void
    {
        try {
            $raw = file_get_contents($filePath);

            if (empty($raw)) {
                return;
            }

            $payloadData = json_decode($raw, true);

            if (!is_array($payloadData) || !isset($payloadData['payload'])) {
                $this->logger->error('Invalid queue file format', [
                    'file' => $filePath
                ]);

                unlink($filePath);

                return;
            }

            $payload = $payloadData['payload'];
            $userId = $payload['userId'] ?? null;

            if (empty($userId)) {
                $this->logger->error('Missing userId in queue payload', [
                    'file' => $filePath
                ]);

                unlink($filePath);

                return;
            }

            $user = $this->userRepository->findById((int) $userId);
            if (empty($user)) {
                $this->logger->error('User not found for queued email', [
                    'userId' => $userId,
                    'file' => $filePath
                ]);

                unlink($filePath);

                return;
            }

            $this->emailService->sendWelcomeEmail($user);

            unlink($filePath);
        } catch (\Throwable $e) {
            $this->logger->error('Failed to process queued welcome email', [
                'file' => $filePath,
                'error' => $e->getMessage()
            ]);
        }
    }
}


