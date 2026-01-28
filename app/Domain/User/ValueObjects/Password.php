<?php

declare(strict_types=1);

namespace App\Domain\User\ValueObjects;

use App\Domain\Shared\Exceptions\DomainException;
use Illuminate\Support\Facades\Hash;

final readonly class Password
{
    private const MIN_LENGTH = 8;

    private function __construct(
        private string $hashedValue
    ) {}

    public static function fromPlainText(string $password): self
    {
        self::validate($password);

        return new self(Hash::make($password));
    }

    public static function fromHash(string $hashedPassword): self
    {
        return new self($hashedPassword);
    }

    public function verify(string $plainPassword): bool
    {
        return Hash::check($plainPassword, $this->hashedValue);
    }

    public function value(): string
    {
        return $this->hashedValue;
    }

    private static function validate(string $password): void
    {
        if (strlen($password) < self::MIN_LENGTH) {
            throw DomainException::invalidPassword(
                sprintf('Password must be at least %d characters', self::MIN_LENGTH)
            );
        }
    }
}
