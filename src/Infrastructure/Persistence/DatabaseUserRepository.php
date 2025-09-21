<?php

declare(strict_types = 1);

namespace App\Infrastructure\Persistence;

use App\Domain\User\Exceptions\UserAlreadyExistsException;
use App\Domain\User\Exceptions\ValidationException;
use App\Domain\User\UserRepositoryInterface;
use App\Domain\User\User;
use App\Domain\User\Email;
use App\Infrastructure\Persistence\Exceptions\DatabaseException;
use App\Shared\Repository\BaseRepository;
use App\Infrastructure\Persistence\Mappers\UserRowMapper;

final class DatabaseUserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(
        private DatabaseConnection $db,
        private UserRowMapper $userRowMapper
    ) { }

    /**
     * @param User $user
     * @return User
     * @throws DatabaseException|UserAlreadyExistsException|ValidationException
     */
    public function save(User $user): User
    {
        $userExists = $this->findById(
            $user->getId()
        );

        if (!empty($userExists)) {
            throw new UserAlreadyExistsException('Insert is not implemented');
        }

        try {
            $this->db->execute(
                "INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, ?)",
                [
                    $user->getName()->value(),
                    $user->getEmail()->value(),
                    $user->getPassword()->getHash(),
                    $user->getCreatedAt()->format('Y-m-d H:i:s'),
                ]
            );
        } catch (DatabaseException $e) {
            $this->logger->error('Failed to insert user', [
                'userId' => $user->getId(),
                'email' => $user->getEmail()->value(),
                'name' => $user->getName()->value(),
                'error' => $e->getMessage()
            ]);

            throw new DatabaseException('Failed to insert user');
        }

        return User::reconstitute(
            $this->db->lastInsertId(),
            $user->getName(),
            $user->getEmail(),
            $user->getPassword(),
            $user->getCreatedAt()
        );
    }

    /**
     * @param User $user
     * @return bool
     */
    public function delete(User $user): bool
    {
        return $this->db->execute("DELETE FROM users WHERE id = ?", [$user->getId()]);
    }


    /**
     * @param Email $email
     * @return User|null
     * @throws DatabaseException|ValidationException
     */
    public function findByEmail(Email $email): ?User
    {
        $data = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email->value()]);

        return $data ? $this->userRowMapper->map($data) : null;
    }

    /**
     * @param int $id
     * @return User|null
     * @throws DatabaseException|ValidationException
     */
    public function findById(int $id): ?User
    {
        $data = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);

        return $data ? $this->userRowMapper->map($data) : null;
    }
}