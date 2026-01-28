<?php

declare(strict_types=1);

namespace App\Application\UseCases\User;

use App\Application\DTOs\User\UserResponseDTO;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Repositories\UserRepositoryInterface;

class GetUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function execute(string $id): UserResponseDTO
    {
        $uuid = Uuid::fromString($id);

        $user = $this->userRepository->findById($uuid);

        if ($user === null) {
            throw DomainException::entityNotFound('User', $id);
        }

        return UserResponseDTO::fromEntity($user);
    }

    /**
     * @return UserResponseDTO[]
     */
    public function list(int $page = 1, int $perPage = 15): array
    {
        $users = $this->userRepository->findAll($page, $perPage);

        return array_map(
            fn ($user) => UserResponseDTO::fromEntity($user),
            $users
        );
    }

    public function count(): int
    {
        return $this->userRepository->count();
    }
}
