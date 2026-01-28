<?php

declare(strict_types=1);

use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\User\ValueObjects\Password;

describe('Password Value Object', function () {
    it('creates password from plain text', function () {
        $password = Password::fromPlainText('password123');

        expect($password->value())->not->toBe('password123');
        expect($password->value())->toStartWith('$2y$');
    });

    it('verifies correct password', function () {
        $password = Password::fromPlainText('password123');

        expect($password->verify('password123'))->toBeTrue();
    });

    it('rejects incorrect password', function () {
        $password = Password::fromPlainText('password123');

        expect($password->verify('wrongpassword'))->toBeFalse();
    });

    it('creates password from existing hash', function () {
        $hash = password_hash('password123', PASSWORD_BCRYPT);
        $password = Password::fromHash($hash);

        expect($password->value())->toBe($hash);
        expect($password->verify('password123'))->toBeTrue();
    });

    it('throws exception for password shorter than 8 characters', function () {
        Password::fromPlainText('short');
    })->throws(DomainException::class, 'Password must be at least 8 characters');

    it('accepts password exactly 8 characters', function () {
        $password = Password::fromPlainText('12345678');

        expect($password->verify('12345678'))->toBeTrue();
    });
});
