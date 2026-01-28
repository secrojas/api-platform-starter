<?php

declare(strict_types=1);

use App\Application\DTOs\User\CreateUserDTO;
use App\Application\UseCases\User\CreateUserUseCase;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Shared\ValueObjects\Email;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\Services\UserDomainService;
use App\Domain\User\ValueObjects\Password;

beforeEach(function () {
    $this->userRepository = Mockery::mock(UserRepositoryInterface::class);
    $this->userDomainService = new UserDomainService($this->userRepository);
    $this->useCase = new CreateUserUseCase($this->userDomainService);
});

afterEach(function () {
    Mockery::close();
});

describe('CreateUserUseCase', function () {
    it('creates a user successfully', function () {
        $dto = new CreateUserDTO(
            name: 'John Doe',
            email: 'john@example.com',
            password: 'password123',
        );

        $this->userRepository
            ->shouldReceive('emailExists')
            ->once()
            ->andReturn(false);

        $this->userRepository
            ->shouldReceive('save')
            ->once();

        $result = $this->useCase->execute($dto);

        expect($result->name)->toBe('John Doe');
        expect($result->email)->toBe('john@example.com');
        expect($result->id)->not->toBeEmpty();
    });

    it('throws exception when email already exists', function () {
        $dto = new CreateUserDTO(
            name: 'John Doe',
            email: 'existing@example.com',
            password: 'password123',
        );

        $this->userRepository
            ->shouldReceive('emailExists')
            ->once()
            ->andReturn(true);

        $this->useCase->execute($dto);
    })->throws(DomainException::class, 'already exists');

    it('throws exception for invalid email', function () {
        $dto = new CreateUserDTO(
            name: 'John Doe',
            email: 'invalid-email',
            password: 'password123',
        );

        $this->useCase->execute($dto);
    })->throws(DomainException::class, 'Invalid email');

    it('throws exception for short password', function () {
        $dto = new CreateUserDTO(
            name: 'John Doe',
            email: 'john@example.com',
            password: 'short',
        );

        $this->useCase->execute($dto);
    })->throws(DomainException::class, 'at least 8 characters');
});
