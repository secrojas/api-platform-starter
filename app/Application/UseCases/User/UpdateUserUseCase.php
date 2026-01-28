<?php

declare(strict_types=1);

namespace App\Application\UseCases\User;

use App\Application\DTOs\User\UpdateUserDTO;
use App\Application\DTOs\User\UserResponseDTO;
use App\Domain\Shared\ValueObjects\Email;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Services\UserDomainService;

class UpdateUserUseCase
{
    public function __construct(
        private readonly UserDomainService $userDomainService
    ) {}

    public function execute(UpdateUserDTO $dto): UserResponseDTO
    {
        $id = Uuid::fromString($dto->id);
        $email = $dto->email !== null ? Email::fromString($dto->email) : null;

        $user = $this->userDomainService->updateUser(
            id: $id,
            name: $dto->name,
            email: $email,
        );

        return UserResponseDTO::fromEntity($user);
    }
}
