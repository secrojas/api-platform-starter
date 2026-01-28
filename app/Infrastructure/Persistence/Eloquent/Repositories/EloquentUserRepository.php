<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Shared\ValueObjects\Email;
use App\Domain\Shared\ValueObjects\Uuid;
use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\ValueObjects\Password;
use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use DateTimeImmutable;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(Uuid $id): ?User
    {
        $model = UserModel::find($id->value());

        return $model ? $this->toDomainEntity($model) : null;
    }

    public function findByEmail(Email $email): ?User
    {
        $model = UserModel::where('email', $email->value())->first();

        return $model ? $this->toDomainEntity($model) : null;
    }

    public function save(User $user): void
    {
        UserModel::updateOrCreate(
            ['id' => $user->id()->value()],
            [
                'name' => $user->name(),
                'email' => $user->email()->value(),
                'password' => $user->password()->value(),
                'email_verified_at' => $user->emailVerifiedAt(),
            ]
        );
    }

    public function delete(Uuid $id): void
    {
        UserModel::destroy($id->value());
    }

    public function emailExists(Email $email, ?Uuid $excludeId = null): bool
    {
        $query = UserModel::where('email', $email->value());

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId->value());
        }

        return $query->exists();
    }

    public function findAll(int $page = 1, int $perPage = 15): array
    {
        $models = UserModel::query()
            ->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return $models->map(fn ($model) => $this->toDomainEntity($model))->all();
    }

    public function count(): int
    {
        return UserModel::count();
    }

    private function toDomainEntity(UserModel $model): User
    {
        $user = new User(
            id: Uuid::fromString($model->id),
            name: $model->name,
            email: Email::fromString($model->email),
            password: Password::fromHash($model->password),
            createdAt: new DateTimeImmutable($model->created_at->toDateTimeString()),
            updatedAt: new DateTimeImmutable($model->updated_at->toDateTimeString()),
        );

        if ($model->email_verified_at) {
            $user->setEmailVerifiedAt(
                new DateTimeImmutable($model->email_verified_at->toDateTimeString())
            );
        }

        return $user;
    }
}
