<?php

use App\Models\User;

describe('register', function () {
    it('ルートが登録されている', function () {
        $this->postJson('/api/auth/register')
            ->assertUnprocessable();
    });

    it('ユーザーを登録してトークンを返す', function () {
        $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
            ->assertCreated()
            ->assertJsonStructure(['token', 'user']);
    });

    it('ユーザーがDBに作成される', function () {
        $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    });
});

describe('login', function () {
    it('ルートが登録されている', function () {
        $this->postJson('/api/auth/login')
            ->assertUnprocessable();
    });

    it('正しい認証情報でトークンを返す', function () {
        $user = User::factory()->create(['password' => bcrypt('password')]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertSuccessful()
            ->assertJsonStructure(['token', 'user']);
    });

    it('誤った認証情報で401を返す', function () {
        $user = User::factory()->create(['password' => bcrypt('password')]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized();
    });
});

describe('logout', function () {
    it('未認証の場合は401を返す', function () {
        $this->postJson('/api/auth/logout')
            ->assertUnauthorized();
    });

    it('トークンを削除して204を返す', function () {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertNoContent();
    });
});
