<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\Mock;

use App\Application\DTOs\User\UserResponseDTO;
use App\Domain\Integration\Contracts\ExternalUserServiceInterface;
use DateTimeImmutable;
use Illuminate\Support\Facades\Log;

class MockExternalUserService implements ExternalUserServiceInterface
{
    public function findByExternalId(string $id): ?UserResponseDTO
    {
        Log::info('MockExternalUserService: findByExternalId', ['id' => $id]);

        return new UserResponseDTO(
            id: $id,
            name: 'Mock User',
            email: "mock-{$id}@example.com",
            emailVerifiedAt: new DateTimeImmutable(),
            createdAt: new DateTimeImmutable(),
            updatedAt: new DateTimeImmutable(),
        );
    }

    public function syncUser(UserResponseDTO $user): bool
    {
        Log::info('MockExternalUserService: syncUser', [
            'id' => $user->id,
            'email' => $user->email,
        ]);

        return true;
    }
}
