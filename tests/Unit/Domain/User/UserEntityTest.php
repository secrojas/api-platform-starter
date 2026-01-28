<?php

declare(strict_types=1);

use App\Domain\Shared\ValueObjects\Email;
use App\Domain\User\Entities\User;
use App\Domain\User\ValueObjects\Password;

describe('User Entity', function () {
    it('creates a user with valid data', function () {
        $user = User::create(
            name: 'John Doe',
            email: Email::fromString('john@example.com'),
            password: Password::fromPlainText('password123'),
        );

        expect($user->name())->toBe('John Doe');
        expect($user->email()->value())->toBe('john@example.com');
        expect($user->id()->value())->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i');
        expect($user->isEmailVerified())->toBeFalse();
    });

    it('updates user name', function () {
        $user = User::create(
            name: 'John Doe',
            email: Email::fromString('john@example.com'),
            password: Password::fromPlainText('password123'),
        );

        $originalUpdatedAt = $user->updatedAt();
        usleep(1000); // Small delay to ensure timestamp changes

        $user->updateName('Jane Doe');

        expect($user->name())->toBe('Jane Doe');
        expect($user->updatedAt())->toBeGreaterThanOrEqual($originalUpdatedAt);
    });

    it('updates user email and resets verification', function () {
        $user = User::create(
            name: 'John Doe',
            email: Email::fromString('john@example.com'),
            password: Password::fromPlainText('password123'),
        );

        $user->verifyEmail();
        expect($user->isEmailVerified())->toBeTrue();

        $newEmail = Email::fromString('new@example.com');
        $user->updateEmail($newEmail);

        expect($user->email()->value())->toBe('new@example.com');
        expect($user->isEmailVerified())->toBeFalse();
    });

    it('verifies email', function () {
        $user = User::create(
            name: 'John Doe',
            email: Email::fromString('john@example.com'),
            password: Password::fromPlainText('password123'),
        );

        expect($user->isEmailVerified())->toBeFalse();
        expect($user->emailVerifiedAt())->toBeNull();

        $user->verifyEmail();

        expect($user->isEmailVerified())->toBeTrue();
        expect($user->emailVerifiedAt())->not->toBeNull();
    });

    it('updates password', function () {
        $user = User::create(
            name: 'John Doe',
            email: Email::fromString('john@example.com'),
            password: Password::fromPlainText('password123'),
        );

        $oldPassword = $user->password();
        $user->updatePassword(Password::fromPlainText('newpassword123'));

        expect($user->password())->not->toBe($oldPassword);
        expect($user->password()->verify('newpassword123'))->toBeTrue();
    });
});
