<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\External;

use App\Application\DTOs\User\UserResponseDTO;
use App\Domain\Integration\Contracts\ExternalUserServiceInterface;
use App\Infrastructure\Http\Clients\ExternalUserClient;
use DateTimeImmutable;

class ExternalUserService implements ExternalUserServiceInterface
{
    public function __construct(
        private readonly ExternalUserClient $client
    ) {}

    public function findByExternalId(string $id): ?UserResponseDTO
    {
        $data = $this->client->findUser($id);

        if ($data === null) {
            return null;
        }

        return new UserResponseDTO(
            id: $data['id'],
            name: $data['name'],
            email: $data['email'],
            emailVerifiedAt: isset($data['email_verified_at'])
                ? new DateTimeImmutable($data['email_verified_at'])
                : null,
            createdAt: new DateTimeImmutable($data['created_at']),
            updatedAt: new DateTimeImmutable($data['updated_at']),
        );
    }

    public function syncUser(UserResponseDTO $user): bool
    {
        return $this->client->syncUser($user->toArray());
    }
}
