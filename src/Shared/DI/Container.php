<?php

declare(strict_types = 1);

namespace App\Shared\DI;

final class Container
{
    /** @var array<class-string, callable(self):mixed> */
    private array $definitions = [];

    /** @var array<class-string, mixed> */
    private array $instances = [];

    public function set(string $id, callable $factory): void
    {
        $this->definitions[$id] = $factory;
    }

    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        if (!isset($this->definitions[$id])) {
            throw new \RuntimeException("Service not found: {$id}");
        }

        $instance = ($this->definitions[$id])($this);
        $this->instances[$id] = $instance;

        return $instance;
    }
}


