<?php

declare(strict_types=1);

namespace App\Domain\Integration\Contracts;

use App\Application\DTOs\User\UserResponseDTO;

interface ExternalUserServiceInterface
{
    public function findByExternalId(string $id): ?UserResponseDTO;

    public function syncUser(UserResponseDTO $user): bool;
}
