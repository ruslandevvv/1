<?php

declare(strict_types = 1);

namespace App\Domain\User;

use DateTimeImmutable;

final class User
{
    private function __construct(
        private Name $name,
        private Email $email,
        private Password $password,
        private ?int $id,
        private DateTimeImmutable $createdAt,
    )
    { }

    /**
     * @param Name $name
     * @param Email $email
     * @param Password $password
     * @return self
     */
    public static function new
    (
        Name $name,
        Email $email,
        Password $password
    ): self
    {
        return new self($name, $email, $password, null, new DateTimeImmutable());
    }

    /**
     * @param int $id ,
     * @param Name $name
     * @param Email $email
     * @param Password $password
     * @param DateTimeImmutable $createdAt
     * @return self
     */
    public static function reconstitute
    (
        int $id,
        Name $name,
        Email $email,
        Password $password,
        DateTimeImmutable $createdAt
    ): self {
        return new self($name, $email, $password, $id, $createdAt);
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Name
     */
    public function getName(): Name
    {
        return $this->name;
    }

    /**
     * @return Email
     */
    public function getEmail(): Email
    {
        return $this->email;
    }

    /**
     * @return Password
     */
    public function getPassword(): Password
    {
        return $this->password;
    }

    /**
     * @return DateTimeImmutable
     */
    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}