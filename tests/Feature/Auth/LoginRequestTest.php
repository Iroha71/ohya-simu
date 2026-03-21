<?php

describe('emailのバリデーション', function () {
    it('境界値テスト', function (mixed $email, bool $isValid) {
        $data = [
            'email' => $email,
            'password' => 'password',
        ];

        $response = $this->postJson('/api/auth/login', $data);

        if ($isValid) {
            // バリデーションは通る（認証失敗で401）
            $response->assertUnauthorized();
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
});

describe('passwordのバリデーション', function () {
    it('境界値テスト', function (mixed $password, bool $isValid) {
        $data = [
            'email' => 'test@example.com',
            'password' => $password,
        ];

        $response = $this->postJson('/api/auth/login', $data);

        if ($isValid) {
            // バリデーションは通る（認証失敗で401）
            $response->assertUnauthorized();
        } else {
            $response->assertUnprocessable()
                ->assertJsonValidationErrors(['password']);
        }
    })->with([
        '正常: 文字列'   => ['password', true],
        '異常: null'     => [null, false],
        '異常: 空文字'   => ['', false],
    ]);
});
