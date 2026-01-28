<?php

declare(strict_types=1);

namespace App\Domain\User\Services;

use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Email;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Password;

class UserDomainService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function createUser(string $name, Email $email, Password $password): User
    {
        if ($this->userRepository->emailExists($email)) {
            throw DomainException::duplicateEntry('User', 'email', $email->value());
        }

        $user = User::create($name, $email, $password);
        $this->userRepository->save($user);

        return $user;
    }

    public function updateUser(Uuid $id, ?string $name = null, ?Email $email = null): User
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw DomainException::entityNotFound('User', $id->value());
        }

        if ($name !== null) {
            $user->updateName($name);
        }

        if ($email !== null && ! $email->equals($user->email())) {
            if ($this->userRepository->emailExists($email, $id)) {
                throw DomainException::duplicateEntry('User', 'email', $email->value());
            }
            $user->updateEmail($email);
        }

        $this->userRepository->save($user);

        return $user;
    }

    public function changePassword(Uuid $id, Password $newPassword): void
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            throw DomainException::entityNotFound('User', $id->value());
        }

        $user->updatePassword($newPassword);
        $this->userRepository->save($user);
    }
}
