<?php

declare(strict_types=1);

namespace App\Application\DTOs\User;

use App\Domain\User\Entities\User;
use DateTimeImmutable;

final readonly class UserResponseDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public ?DateTimeImmutable $emailVerifiedAt,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {}

    public static function fromEntity(User $user): self
    {
        return new self(
            id: $user->id()->value(),
            name: $user->name(),
            email: $user->email()->value(),
            emailVerifiedAt: $user->emailVerifiedAt(),
            createdAt: $user->createdAt(),
            updatedAt: $user->updatedAt(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->emailVerifiedAt?->format('Y-m-d\TH:i:s\Z'),
            'created_at' => $this->createdAt->format('Y-m-d\TH:i:s\Z'),
            'updated_at' => $this->updatedAt->format('Y-m-d\TH:i:s\Z'),
        ];
    }
}
