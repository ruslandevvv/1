<?php

declare(strict_types = 1);

namespace App\Shared\Logger;

interface LoggerInterface
{

    /**
     * @param LoggerLevel $level
     * @param string $message
     * @param array $context
     * @return void
     */
    public function write(LoggerLevel $level, string $message, array $context): void;

    /**
     * @param string $message
     * @param array $context
     * @return void
     */
    public function info(string $message, array $context): void;

    /**
     * @param string $message
     * @param array $context
     * @return void
     */
    public function error(string $message, array $context): void;
}