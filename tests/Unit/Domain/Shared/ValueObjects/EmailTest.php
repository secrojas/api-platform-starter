<?php

declare(strict_types=1);

use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Email;

describe('Email Value Object', function () {
    it('creates an email from a valid string', function () {
        $email = Email::fromString('test@example.com');

        expect($email->value())->toBe('test@example.com');
    });

    it('normalizes email to lowercase', function () {
        $email = Email::fromString('TEST@EXAMPLE.COM');

        expect($email->value())->toBe('test@example.com');
    });

    it('trims whitespace from email', function () {
        $email = Email::fromString('  test@example.com  ');

        expect($email->value())->toBe('test@example.com');
    });

    it('throws exception for invalid email', function () {
        Email::fromString('invalid-email');
    })->throws(DomainException::class, 'Invalid email address');

    it('throws exception for empty email', function () {
        Email::fromString('');
    })->throws(DomainException::class, 'Invalid email address');

    it('compares two emails for equality', function () {
        $email1 = Email::fromString('test@example.com');
        $email2 = Email::fromString('test@example.com');
        $email3 = Email::fromString('other@example.com');

        expect($email1->equals($email2))->toBeTrue();
        expect($email1->equals($email3))->toBeFalse();
    });

    it('converts to string', function () {
        $email = Email::fromString('test@example.com');

        expect((string) $email)->toBe('test@example.com');
    });
});
