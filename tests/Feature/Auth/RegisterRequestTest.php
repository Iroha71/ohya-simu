<?php

use App\Models\User;

describe('nameのバリデーション', function () {
    it('境界値テスト', function (mixed $name, bool $isValid) {
        $data = [
            'name' => $name,
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $response = $this->postJson('/api/auth/register', $data);

        if ($isValid) {
            $response->assertCreated();
        } else {
            $response->assertUnprocessable()
                ->assertJsonValidationErrors(['name']);
        }
    })->with([
        '正常: 通常文字列'       => ['Test User', true],
        '異常: null'             => [null, false],
        '異常: 空文字'           => ['', false],
        '正常: 最大長(255文字)'  => [str_repeat('a', 255), true],
        '異常: 最大長超過(256文字)' => [str_repeat('a', 256), false],
    ]);
});

describe('emailのバリデーション', function () {
    it('境界値テスト', function (mixed $email, bool $isValid) {
        $data = [
            'name' => 'Test User',
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $response = $this->postJson('/api/auth/register', $data);

        if ($isValid) {
            $response->assertCreated();
        } else {
            $response->assertUnprocessable()
                ->assertJsonValidationErrors(['email']);
        }
    })->with([
        '正常: 正しい形式'       => ['test@example.com', true],
        '異常: null'             => [null, false],
        '異常: 空文字'           => ['', false],
        '異常: メール形式でない' => ['not-an-email', false],
    ]);

    it('重複したemailで422を返す', function () {
        User::factory()->create(['email' => 'test@example.com']);

        $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    });
});

describe('passwordのバリデーション', function () {
    it('境界値テスト', function (mixed $password, mixed $confirmation, bool $isValid) {
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => $password,
            'password_confirmation' => $confirmation,
        ];

        $response = $this->postJson('/api/auth/register', $data);

        if ($isValid) {
            $response->assertCreated();
        } else {
            $response->assertUnprocessable()
                ->assertJsonValidationErrors(['password']);
        }
    })->with([
        '正常: 最小長(8文字)'      => ['password', 'password', true],
        '異常: 最小長未満(7文字)'  => ['passwor', 'passwor', false],
        '異常: null'               => [null, null, false],
        '異常: 空文字'             => ['', '', false],
        '異常: 確認と不一致'       => ['password', 'different', false],
    ]);
});
