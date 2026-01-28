<?php

declare(strict_types=1);

namespace App\Domain\User\Repositories;

use App\Domain\Shared\ValueObjects\Email;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Entities\User;

interface UserRepositoryInterface
{
    public function findById(Uuid $id): ?User;

    public function findByEmail(Email $email): ?User;

    public function save(User $user): void;

    public function delete(Uuid $id): void;

    public function emailExists(Email $email, ?Uuid $excludeId = null): bool;

    /**
     * @return User[]
     */
    public function findAll(int $page = 1, int $perPage = 15): array;

    public function count(): int;
}
