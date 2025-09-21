<?php

declare(strict_types = 1);

namespace App\Infrastructure\Persistence;

use App\Infrastructure\Persistence\Exceptions\DatabaseException;
use PDO;

final class PDOConnection implements DatabaseConnection
{
    public function __construct(
        private PDO $pdo
    ) { }

    /**
     * @param string $query
     * @param array $params
     * @return bool
     * @throws DatabaseException
     */
    public function execute(string $query, array $params = []): bool
    {
        try {
            $stmt = $this->pdo->prepare($query);
            $success = $stmt->execute($params);

            if (empty($success)) {
                $errorInfo = $stmt->errorInfo();
                $message = $errorInfo[2] ?? 'Statement execution failed';
                $sqlState = $errorInfo[0] ?? '0';

                throw new DatabaseException($message, (int) $sqlState);
            }

            return true;
        } catch (\PDOException $e) {
            throw new DatabaseException(
                $e->getMessage(), (int) $e->getCode(), $e
            );
        }
    }

    /**
     * @param string $query
     * @param array $params
     * @return array|null
     * @throws DatabaseException
     */
    public function fetch(string $query, array $params = []): ?array
    {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);

            return $row === false ? null : $row;
        } catch (\PDOException $e) {
            throw new DatabaseException(
                $e->getMessage(), (int) $e->getCode(), $e
            );
        }
    }

    /**
     * @param string $query
     * @param array $params
     * @return array
     * @throws DatabaseException
     */
    public function fetchAll(string $query, array $params = []): array
    {
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            throw new DatabaseException(
                $e->getMessage(), (int) $e->getCode(), $e
            );
        }
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }
}