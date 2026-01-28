<?php

declare(strict_types=1);

namespace App\Application\UseCases\Auth;

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

class RefreshTokenUseCase
{
    public function execute(UserModel $user): array
    {
        $user->currentAccessToken()->delete();
        $newToken = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $newToken,
        ];
    }
}
