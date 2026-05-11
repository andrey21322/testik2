<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

describe('Authentication', function () {
    describe('POST /api/v1/auth/register', function () {
        it('registers a new user and returns token', function () {
            $response = $this->postJson('/api/v1/auth/register', [
                'name'                  => 'Test User',
                'email'                 => 'test@example.com',
                'password'              => 'password123',
                'password_confirmation' => 'password123',
            ]);

            $response->assertCreated()
                ->assertJsonStructure([
                    'user'  => ['id', 'name', 'email', 'notifications_enabled', 'created_at'],
                    'token',
                ]);

            expect(User::where('email', 'test@example.com')->exists())->toBeTrue();
        });

        it('rejects duplicate email', function () {
            User::factory()->create(['email' => 'existing@example.com']);

            $this->postJson('/api/v1/auth/register', [
                'name'                  => 'Test',
                'email'                 => 'existing@example.com',
                'password'              => 'password123',
                'password_confirmation' => 'password123',
            ])->assertUnprocessable()
              ->assertJsonValidationErrors(['email']);
        });

        it('validates required fields', function () {
            $this->postJson('/api/v1/auth/register', [])
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['name', 'email', 'password']);
        });

        it('requires password confirmation', function () {
            $this->postJson('/api/v1/auth/register', [
                'name'     => 'Test',
                'email'    => 'test@example.com',
                'password' => 'password123',
            ])->assertUnprocessable()
              ->assertJsonValidationErrors(['password']);
        });

        it('requires minimum password length', function () {
            $this->postJson('/api/v1/auth/register', [
                'name'                  => 'Test',
                'email'                 => 'test@example.com',
                'password'              => 'short',
                'password_confirmation' => 'short',
            ])->assertUnprocessable()
              ->assertJsonValidationErrors(['password']);
        });
    });

    describe('POST /api/v1/auth/login', function () {
        it('logs in with valid credentials', function () {
            $user = User::factory()->create(['password' => Hash::make('secret123')]);

            $this->postJson('/api/v1/auth/login', [
                'email'    => $user->email,
                'password' => 'secret123',
            ])->assertOk()
              ->assertJsonStructure(['user', 'token']);
        });

        it('rejects invalid password', function () {
            $user = User::factory()->create();

            $this->postJson('/api/v1/auth/login', [
                'email'    => $user->email,
                'password' => 'wrongpassword',
            ])->assertUnprocessable()
              ->assertJsonValidationErrors(['email']);
        });

        it('rejects non-existent email', function () {
            $this->postJson('/api/v1/auth/login', [
                'email'    => 'nobody@example.com',
                'password' => 'password123',
            ])->assertUnprocessable();
        });
    });

    describe('POST /api/v1/auth/logout', function () {
        it('logs out authenticated user', function () {
            $user  = User::factory()->create();
            $token = $user->createToken('api')->plainTextToken;

            $this->withToken($token)
                ->postJson('/api/v1/auth/logout')
                ->assertOk()
                ->assertJson(['message' => 'Logged out successfully.']);
        });

        it('requires authentication', function () {
            $this->postJson('/api/v1/auth/logout')
                ->assertUnauthorized();
        });
    });

    describe('GET /api/v1/auth/me', function () {
        it('returns authenticated user', function () {
            $user = User::factory()->create();

            $this->actingAs($user)
                ->getJson('/api/v1/auth/me')
                ->assertOk()
                ->assertJsonPath('user.email', $user->email);
        });

        it('requires authentication', function () {
            $this->getJson('/api/v1/auth/me')
                ->assertUnauthorized();
        });
    });
});
