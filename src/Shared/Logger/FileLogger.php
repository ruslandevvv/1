<?php

declare(strict_types = 1);

namespace App\Shared\Logger;

final class FileLogger implements LoggerInterface
{
    private ?string $directory = null;
    private ?string $filename = null;
    private int $size = 10485760;

    /**
     * @param LoggerLevel $level
     * @param string $message
     * @param array $context
     * @return void
     */
    public function write(
        LoggerLevel $level,
        string $message,
        array $context
    ): void
    {
        $path = $this->getFullPath();

        if (file_exists($path) && filesize($path) > $this->size) {
            rename($path, sprintf('%s.%s', $path, date('Y-m-d H:i:s')));
        }

        $line = sprintf(
            '[%s] %s %s %s\n',
            date('c'),
            $level->name,
            $message,
            json_encode($context, JSON_UNESCAPED_UNICODE)
        );

        file_put_contents($path, $line, FILE_APPEND);
    }

    /**
     * @param string $directory
     * @return void
     */
    public function setDirectory(string $directory): void
    {
        $trimmedDirectory = trim($directory);

        if (empty($trimmedDirectory)) {
            throw new \InvalidArgumentException('Directory cannot be empty');
        }

        $normalizedDirectory = rtrim($directory, "/\\");

        if (!is_dir($normalizedDirectory)) {
            mkdir($normalizedDirectory, 0775, true);
        }

        $this->directory = $normalizedDirectory;
    }

    /**
     * @param int $size
     * @return void
     */
    public function setMaxSize(int $size): void
    {
        if (empty($size)) {
            throw new \InvalidArgumentException('Max size must be greater than 0');
        }

        $this->size = $size;
    }

    /**
     * @param string $filename
     * @return void
     */
    public function setFilename(string $filename): void
    {
        $trimmedFilename = trim($filename);

        if (empty($trimmedFilename)) {
            throw new \InvalidArgumentException('Filename cannot be empty');
        }
        if (str_contains($trimmedFilename, '/') || str_contains($trimmedFilename, '\\')) {
            throw new \InvalidArgumentException('Filename must not contain path separators');
        }

        $this->filename = $trimmedFilename;
    }

    /**
     * @return string
     */
    private function getFullPath(): string
    {
        $directory = $this->directory ?? '.';
        $filename = $this->filename ?? 'app.log';

        $normalizedDirectory = rtrim($directory, "/\\");

        return sprintf('%s%s%s', $normalizedDirectory, DIRECTORY_SEPARATOR, $filename);
    }

    /**
     * @param string $message
     * @param array $context
     * @return void
     */
    public function error(string $message, array $context): void
    {
        $this->write(LoggerLevel::ERROR, $message, $context);
    }

    /**
     * @param string $message
     * @param array $context
     * @return void
     */
    public function info(string $message, array $context): void
    {
        $this->write(LoggerLevel::INFO, $message, $context);
    }
}