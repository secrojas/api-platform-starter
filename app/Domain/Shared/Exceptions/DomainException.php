<?php

declare(strict_types=1);

namespace App\Domain\Shared\Exceptions;

use Exception;

class DomainException extends Exception
{
    public static function invalidEmail(string $email): self
    {
        return new self("Invalid email address: {$email}");
    }

    public static function invalidUuid(string $uuid): self
    {
        return new self("Invalid UUID: {$uuid}");
    }

    public static function invalidPassword(string $reason): self
    {
        return new self("Invalid password: {$reason}");
    }

    public static function entityNotFound(string $entity, string $id): self
    {
        return new self("{$entity} with ID {$id} not found");
    }

    public static function duplicateEntry(string $entity, string $field, string $value): self
    {
        return new self("{$entity} with {$field} '{$value}' already exists");
    }

    public static function unauthorized(string $message = 'Unauthorized action'): self
    {
        return new self($message);
    }
}
