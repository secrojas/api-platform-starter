<?php

declare(strict_types=1);

namespace App\Application\UseCases\Auth;

use App\Domain\Auth\Events\UserLoggedOut;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;

class LogoutUseCase
{
    public function execute(UserModel $user): void
    {
        $user->currentAccessToken()->delete();

        event(new UserLoggedOut(
            userId: $user->id,
            email: $user->email,
        ));
    }
}
