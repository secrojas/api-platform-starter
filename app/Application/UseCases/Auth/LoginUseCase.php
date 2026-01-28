<?php

declare(strict_types=1);

namespace App\Application\UseCases\Auth;

use App\Application\DTOs\Auth\LoginDTO;
use App\Application\DTOs\User\UserResponseDTO;
use App\Domain\Auth\Services\AuthenticationService;
use App\Domain\Shared\ValueObjects\Email;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

class LoginUseCase
{
    public function __construct(
        private readonly AuthenticationService $authService
    ) {}

    public function execute(LoginDTO $dto): array
    {
        $email = Email::fromString($dto->email);
        $user = $this->authService->authenticate($email, $dto->password);

        $eloquentUser = UserModel::find($user->id()->value());
        $token = $eloquentUser->createToken('auth-token')->plainTextToken;

        return [
            'user' => UserResponseDTO::fromEntity($user),
            'token' => $token,
        ];
    }
}
