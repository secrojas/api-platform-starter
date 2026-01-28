<?php

declare(strict_types=1);

namespace App\Domain\Auth\Services;

use App\Domain\Auth\Events\UserLoggedIn;
use App\Domain\Auth\Events\UserLoggedOut;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Email;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;

class AuthenticationService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function authenticate(Email $email, string $password): User
    {
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            throw DomainException::unauthorized('Invalid credentials');
        }

        if (! $user->password()->verify($password)) {
            throw DomainException::unauthorized('Invalid credentials');
        }

        event(new UserLoggedIn($user->id()->value(), $user->email()->value()));

        return $user;
    }

    public function logout(User $user): void
    {
        event(new UserLoggedOut($user->id()->value(), $user->email()->value()));
    }
}
