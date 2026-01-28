<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Create permissions
    Permission::create(['name' => 'users.view', 'guard_name' => 'web']);
    Permission::create(['name' => 'users.create', 'guard_name' => 'web']);
    Permission::create(['name' => 'users.update', 'guard_name' => 'web']);
    Permission::create(['name' => 'users.delete', 'guard_name' => 'web']);

    // Create admin role with all permissions
    $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
    $adminRole->givePermissionTo(Permission::all());

    // Create user role with only view permission
    $userRole = Role::create(['name' => 'user', 'guard_name' => 'web']);
    $userRole->givePermissionTo('users.view');
});

describe('User Management API', function () {
    describe('GET /api/v1/users', function () {
        it('lists users for admin', function () {
            $admin = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]);
            $admin->assignRole('admin');

            UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User 1',
                'email' => 'user1@example.com',
                'password' => bcrypt('password123'),
            ]);

            UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User 2',
                'email' => 'user2@example.com',
                'password' => bcrypt('password123'),
            ]);

            $token = $admin->createToken('test-token')->plainTextToken;

            $response = $this->getJson('/api/v1/users', [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'data',
                        'meta' => [
                            'current_page',
                            'per_page',
                            'total',
                        ],
                    ],
                ]);
        });

        it('fails for user without permission', function () {
            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Regular User',
                'email' => 'user@example.com',
                'password' => bcrypt('password123'),
            ]);
            // No role assigned = no permissions

            $token = $user->createToken('test-token')->plainTextToken;

            $response = $this->getJson('/api/v1/users', [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(403);
        });

        it('fails for unauthenticated request', function () {
            $response = $this->getJson('/api/v1/users');

            $response->assertStatus(401);
        });
    });

    describe('GET /api/v1/users/{id}', function () {
        it('shows user for admin', function () {
            $admin = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]);
            $admin->assignRole('admin');

            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'user@example.com',
                'password' => bcrypt('password123'),
            ]);

            $token = $admin->createToken('test-token')->plainTextToken;

            $response = $this->getJson("/api/v1/users/{$user->id}", [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(200)
                ->assertJsonPath('data.email', 'user@example.com');
        });

        it('returns 404 for non-existent user', function () {
            $admin = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]);
            $admin->assignRole('admin');

            $token = $admin->createToken('test-token')->plainTextToken;
            $nonExistentId = \Illuminate\Support\Str::uuid()->toString();

            $response = $this->getJson("/api/v1/users/{$nonExistentId}", [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(404);
        });
    });

    describe('POST /api/v1/users', function () {
        it('creates user for admin', function () {
            $admin = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]);
            $admin->assignRole('admin');

            $token = $admin->createToken('test-token')->plainTextToken;

            $response = $this->postJson('/api/v1/users', [
                'name' => 'New User',
                'email' => 'newuser@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ], [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(201)
                ->assertJsonPath('data.email', 'newuser@example.com');

            $this->assertDatabaseHas('users', [
                'email' => 'newuser@example.com',
            ]);
        });

        it('fails for user without create permission', function () {
            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Regular User',
                'email' => 'user@example.com',
                'password' => bcrypt('password123'),
            ]);
            $user->assignRole('user');

            $token = $user->createToken('test-token')->plainTextToken;

            $response = $this->postJson('/api/v1/users', [
                'name' => 'New User',
                'email' => 'newuser@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ], [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(403);
        });
    });

    describe('PUT /api/v1/users/{id}', function () {
        it('updates user for admin', function () {
            $admin = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]);
            $admin->assignRole('admin');

            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'user@example.com',
                'password' => bcrypt('password123'),
            ]);

            $token = $admin->createToken('test-token')->plainTextToken;

            $response = $this->putJson("/api/v1/users/{$user->id}", [
                'name' => 'Updated Name',
            ], [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(200)
                ->assertJsonPath('data.name', 'Updated Name');

            $this->assertDatabaseHas('users', [
                'id' => $user->id,
                'name' => 'Updated Name',
            ]);
        });
    });

    describe('DELETE /api/v1/users/{id}', function () {
        it('deletes user for admin', function () {
            $admin = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]);
            $admin->assignRole('admin');

            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'user@example.com',
                'password' => bcrypt('password123'),
            ]);

            $token = $admin->createToken('test-token')->plainTextToken;

            $response = $this->deleteJson("/api/v1/users/{$user->id}", [], [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(204);

            $this->assertDatabaseMissing('users', [
                'id' => $user->id,
            ]);
        });
    });
});
