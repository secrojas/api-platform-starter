<?php

declare(strict_types=1);

namespace App\Application\UseCases\User;

use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Repositories\UserRepositoryInterface;

class DeleteUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function execute(string $id): void
    {
        $uuid = Uuid::fromString($id);

        $user = $this->userRepository->findById($uuid);

        if ($user === null) {
            throw DomainException::entityNotFound('User', $id);
        }

        $this->userRepository->delete($uuid);
    }
}
