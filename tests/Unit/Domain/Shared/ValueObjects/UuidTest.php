<?php

declare(strict_types=1);

use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Uuid;

describe('Uuid Value Object', function () {
    it('generates a valid uuid', function () {
        $uuid = Uuid::generate();

        expect($uuid->value())->toMatch('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i');
    });

    it('creates uuid from valid string', function () {
        $uuidString = '550e8400-e29b-41d4-a716-446655440000';
        $uuid = Uuid::fromString($uuidString);

        expect($uuid->value())->toBe($uuidString);
    });

    it('throws exception for invalid uuid string', function () {
        Uuid::fromString('invalid-uuid');
    })->throws(DomainException::class, 'Invalid UUID');

    it('throws exception for empty string', function () {
        Uuid::fromString('');
    })->throws(DomainException::class, 'Invalid UUID');

    it('compares two uuids for equality', function () {
        $uuid1 = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $uuid2 = Uuid::fromString('550e8400-e29b-41d4-a716-446655440000');
        $uuid3 = Uuid::generate();

        expect($uuid1->equals($uuid2))->toBeTrue();
        expect($uuid1->equals($uuid3))->toBeFalse();
    });

    it('converts to string', function () {
        $uuidString = '550e8400-e29b-41d4-a716-446655440000';
        $uuid = Uuid::fromString($uuidString);

        expect((string) $uuid)->toBe($uuidString);
    });
});
