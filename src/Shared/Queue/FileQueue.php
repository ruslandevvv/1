<?php

declare(strict_types = 1);

namespace App\Shared\Queue;

use App\Shared\Logger\LoggerInterface;
use Random\RandomException;

final class FileQueue implements QueueInterface
{
    public function __construct(
        private string $directory,
        private LoggerInterface $logger
    ) { }

    /**
     *
     * @param string $topic
     * @param array $payload
     * @return void
     * @throws RandomException
     */
    public function publish(string $topic, array $payload): void
    {
        $this->ensureDirectory();

        $filePath = sprintf(
            '%s%s%s%s%s%s%s%s',
            rtrim($this->directory, "/\\"), DIRECTORY_SEPARATOR, $topic,  '_',  date('Y-m-d H:i:s'), '_', bin2hex
            (random_bytes(6)), '.json'
        );

        $content = json_encode([
            'topic' => $topic,
            'payload' => $payload,
            'publishedAt' => date('Y-m-d H:i:s'),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if (empty($content)) {
            $this->logger->error('Queue serialization failed', [
                'topic' => $topic
            ]);

            return;
        }

        try {
            file_put_contents($filePath, $content . PHP_EOL);

            $this->logger->info('Queued message', [
                'topic' => $topic, 'file' => $filePath
            ]);
        } catch (\Throwable $e) {
            $this->logger->error('Queue write failed', [
                'topic' => $topic, 'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * @return void
     */
    private function ensureDirectory(): void
    {
        if (!is_dir($this->directory)) {
            mkdir($this->directory, 0775, true);
        }
    }
}


