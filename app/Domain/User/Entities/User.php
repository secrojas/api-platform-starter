<?php

declare(strict_types=1);

namespace App\Domain\User\Entities;

use App\Domain\Shared\ValueObjects\Email;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\ValueObjects\Password;
use DateTimeImmutable;

class User
{
    private ?DateTimeImmutable $emailVerifiedAt = null;

    public function __construct(
        private Uuid $id,
        private string $name,
        private Email $email,
        private Password $password,
        private DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ) {}

    public static function create(
        string $name,
        Email $email,
        Password $password,
    ): self {
        $now = new DateTimeImmutable();

        return new self(
            id: Uuid::generate(),
            name: $name,
            email: $email,
            password: $password,
            createdAt: $now,
            updatedAt: $now,
        );
    }

    public function id(): Uuid
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function password(): Password
    {
        return $this->password;
    }

    public function emailVerifiedAt(): ?DateTimeImmutable
    {
        return $this->emailVerifiedAt;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function updateName(string $name): void
    {
        $this->name = $name;
        $this->touch();
    }

    public function updateEmail(Email $email): void
    {
        $this->email = $email;
        $this->emailVerifiedAt = null;
        $this->touch();
    }

    public function updatePassword(Password $password): void
    {
        $this->password = $password;
        $this->touch();
    }

    public function verifyEmail(): void
    {
        $this->emailVerifiedAt = new DateTimeImmutable();
        $this->touch();
    }

    public function isEmailVerified(): bool
    {
        return $this->emailVerifiedAt !== null;
    }

    public function setEmailVerifiedAt(?DateTimeImmutable $verifiedAt): void
    {
        $this->emailVerifiedAt = $verifiedAt;
    }

    private function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
