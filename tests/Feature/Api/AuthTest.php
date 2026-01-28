<?php

declare(strict_types=1);

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('Authentication API', function () {
    describe('POST /api/v1/auth/register', function () {
        it('registers a new user', function () {
            $response = $this->postJson('/api/v1/auth/register', [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'user' => [
                            'id',
                            'name',
                            'email',
                        ],
                        'message',
                    ],
                ]);

            $this->assertDatabaseHas('users', [
                'email' => 'john@example.com',
                'name' => 'John Doe',
            ]);
        });

        it('fails with invalid email', function () {
            $response = $this->postJson('/api/v1/auth/register', [
                'name' => 'John Doe',
                'email' => 'invalid-email',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
        });

        it('fails with mismatched passwords', function () {
            $response = $this->postJson('/api/v1/auth/register', [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'password123',
                'password_confirmation' => 'different123',
            ]);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['password']);
        });

        it('fails with short password', function () {
            $response = $this->postJson('/api/v1/auth/register', [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => 'short',
                'password_confirmation' => 'short',
            ]);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['password']);
        });

        it('fails with duplicate email', function () {
            UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Existing User',
                'email' => 'existing@example.com',
                'password' => bcrypt('password123'),
            ]);

            $response = $this->postJson('/api/v1/auth/register', [
                'name' => 'New User',
                'email' => 'existing@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
        });
    });

    describe('POST /api/v1/auth/login', function () {
        it('logs in a user with valid credentials', function () {
            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password123'),
            ]);

            $response = $this->postJson('/api/v1/auth/login', [
                'email' => 'test@example.com',
                'password' => 'password123',
            ]);

            $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data' => [
                        'user' => [
                            'id',
                            'name',
                            'email',
                        ],
                        'token',
                    ],
                ]);
        });

        it('fails with invalid credentials', function () {
            UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password123'),
            ]);

            $response = $this->postJson('/api/v1/auth/login', [
                'email' => 'test@example.com',
                'password' => 'wrongpassword',
            ]);

            $response->assertStatus(401);
        });

        it('fails with non-existent user', function () {
            $response = $this->postJson('/api/v1/auth/login', [
                'email' => 'nonexistent@example.com',
                'password' => 'password123',
            ]);

            $response->assertStatus(401);
        });
    });

    describe('POST /api/v1/auth/logout', function () {
        it('logs out authenticated user', function () {
            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password123'),
            ]);

            $token = $user->createToken('test-token')->plainTextToken;

            $response = $this->postJson('/api/v1/auth/logout', [], [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(200)
                ->assertJsonPath('data.message', 'Logged out successfully');

            // Verify token is deleted
            $this->assertDatabaseMissing('personal_access_tokens', [
                'tokenable_id' => $user->id,
            ]);
        });

        it('fails for unauthenticated request', function () {
            $response = $this->postJson('/api/v1/auth/logout');

            $response->assertStatus(401);
        });
    });

    describe('GET /api/v1/auth/me', function () {
        it('returns current user info', function () {
            $user = UserModel::create([
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password123'),
            ]);

            $token = $user->createToken('test-token')->plainTextToken;

            $response = $this->getJson('/api/v1/auth/me', [
                'Authorization' => "Bearer {$token}",
            ]);

            $response->assertStatus(200)
                ->assertJsonPath('data.email', 'test@example.com')
                ->assertJsonPath('data.name', 'Test User');
        });

        it('fails for unauthenticated request', function () {
            $response = $this->getJson('/api/v1/auth/me');

            $response->assertStatus(401);
        });
    });
});
