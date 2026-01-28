<?php

declare(strict_types=1);

namespace App\Domain\Shared\Contracts;

interface RepositoryInterface
{
    public function findById(string $id): ?object;

    public function findAll(): array;

    public function save(object $entity): void;

    public function delete(string $id): void;
}
