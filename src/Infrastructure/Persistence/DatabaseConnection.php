<?php

declare(strict_types = 1);

namespace App\Infrastructure\Persistence;

interface DatabaseConnection
{
    /**
     * @param string $query
     * @param array $params
     * @return bool
     */
    public function execute(string $query, array $params = []): bool;

    /**
     * @param string $query
     * @param array $params
     * @return array|null
     */
    public function fetch(string $query, array $params = []): ?array;

    /**
     * @param string $query
     * @param array $params
     * @return array
     */
    public function fetchAll(string $query, array $params = []): array;

    /**
     * @return int
     */
    public function lastInsertId(): int;
}