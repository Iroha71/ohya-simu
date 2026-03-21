---
name: laravel-testing
description: "このプロジェクト固有のLaravelテスト方針に従いテストを作成する。Controller・UseCase・FormRequestのテストを対象とし、ルーティング・認証・レスポンス・ビジネスロジック・バリデーション境界値を網羅する。"
---

# Laravel テスト方針

## テスト対象

- **Controller**: ルーティング・認証・レスポンスの検証
- **UseCase**: ビジネスロジックの正常系・異常系・境界値テスト
- **FormRequest**: バリデーションの境界値テスト

---

## テストファイルの作成

```bash
php artisan make:test --pest {Name}Test
```

---

## Controller のテスト方針

### 1. ルーティングが正しいか

名前付きルートとHTTPメソッドを検証する。

```php
it('ルートが正しく登録されている', function () {
    $this->assertRouteExists('buildings.index');
    expect(route('buildings.index'))->toBeString();
});
```

### 2. 未認証時の挙動が正しいか

認証が必要なエンドポイントは `401` を返すことを確認する。

```php
it('未認証の場合は401を返す', function () {
    $this->getJson(route('buildings.index'))
        ->assertUnauthorized();
});
```

### 3. レスポンスが正しいか

認証済みユーザーで正しいステータスコードとレスポンス構造を確認する。

```php
it('一覧を返す', function () {
    $user = User::factory()->create();
    Building::factory(3)->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->getJson(route('buildings.index'))
        ->assertSuccessful()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'popularity'],
            ],
        ]);
});
```

**ステータスコードのアサーション（`assertStatus()` は使わない）:**

| 使用するメソッド | 意味 |
|---|---|
| `assertSuccessful()` | 2xx |
| `assertCreated()` | 201 |
| `assertNoContent()` | 204 |
| `assertUnauthorized()` | 401 |
| `assertForbidden()` | 403 |
| `assertNotFound()` | 404 |
| `assertUnprocessable()` | 422 |

---

## UseCase のテスト方針

### 1. 正常系テスト

期待する結果が返ることを確認する。

```php
it('Buildingを作成できる', function () {
    $user = User::factory()->create();

    $useCase = new CreateBuildingUseCase();
    $building = $useCase->execute($user, name: 'テストビル', popularity: 50.0);

    expect($building)
        ->toBeInstanceOf(Building::class)
        ->name->toBe('テストビル')
        ->popularity->toBe(50.0);
});
```

### 2. 異常系・境界値テスト

データセットを使い、境界値・異常値を網羅する。

```php
it('popularityの境界値テスト', function (float $popularity, bool $shouldSucceed) {
    $user = User::factory()->create();
    $useCase = new CreateBuildingUseCase();

    if (! $shouldSucceed) {
        expect(fn () => $useCase->execute($user, name: 'ビル', popularity: $popularity))
            ->toThrow(InvalidArgumentException::class);

        return;
    }

    $building = $useCase->execute($user, name: 'ビル', popularity: $popularity);
    expect($building->popularity)->toBe($popularity);
})->with([
    '最小値(0)'         => [0.0, true],
    '最大値(100)'       => [100.0, true],
    '最小値未満(-0.01)' => [-0.01, false],
    '最大値超過(100.01)'=> [100.01, false],
]);
```

---

## FormRequest のテスト方針

バリデーションの境界値をデータセットで網羅する。ルールごとにグループ化する。

```php
describe('nameのバリデーション', function () {
    it('境界値テスト', function (mixed $name, bool $isValid) {
        $data = ['name' => $name, 'popularity' => 50.0];

        if ($isValid) {
            expect(fn () => $this->postJson(route('buildings.store'), $data))
                ->not->toThrow(ValidationException::class);
        } else {
            $this->postJson(route('buildings.store'), $data)
                ->assertUnprocessable()
                ->assertJsonValidationErrors(['name']);
        }
    })->with([
        '必須: 値あり'          => ['テストビル', true],
        '必須: null'            => [null, false],
        '必須: 空文字'          => ['', false],
        '最大長: 50文字'        => [str_repeat('あ', 50), true],
        '最大長超過: 51文字'    => [str_repeat('あ', 51), false],
    ]);
});
```

---

## 共通ルール

- `RefreshDatabase` トレイトを使用してテスト間でDBをリセットする
- ファクトリを必ず使用してテストデータを生成する（手動での `create()` は避ける）
- テストの削除は承認なしに行わない
- 実行: `php artisan test --compact --filter=TestName`
