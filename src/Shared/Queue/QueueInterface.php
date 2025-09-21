<?php

declare(strict_types = 1);

namespace App\Shared\Queue;

interface QueueInterface
{
    /**
     *
     * @param string $topic
     * @param array $payload
     * @return void
     */
    public function publish(string $topic, array $payload): void;
}


