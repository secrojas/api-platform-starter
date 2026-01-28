<?php

declare(strict_types=1);

namespace App\Application\UseCases\User;

use App\Application\DTOs\User\CreateUserDTO;
use App\Application\DTOs\User\UserResponseDTO;
use App\Domain\Shared\ValueObjects\Email;
use App\Domain\User\Events\UserCreated;
use App\Domain\User\Services\UserDomainService;
use App\Domain\User\ValueObjects\Password;

class CreateUserUseCase
{
    public function __construct(
        private readonly UserDomainService $userDomainService
    ) {}

    public function execute(CreateUserDTO $dto): UserResponseDTO
    {
        $email = Email::fromString($dto->email);
        $password = Password::fromPlainText($dto->password);

        $user = $this->userDomainService->createUser(
            name: $dto->name,
            email: $email,
            password: $password,
        );

        event(new UserCreated(
            userId: $user->id()->value(),
            email: $user->email()->value(),
            name: $user->name(),
        ));

        return UserResponseDTO::fromEntity($user);
    }
}
