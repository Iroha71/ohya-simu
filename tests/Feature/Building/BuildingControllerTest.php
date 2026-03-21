<?php

use App\Models\Building;
use App\Models\User;

describe('index', function () {
    it('ルートが登録されている', function () {
        $this->getJson('/api/building')
            ->assertUnauthorized();
    });

    it('未認証の場合は401を返す', function () {
        $this->getJson('/api/building')
            ->assertUnauthorized();
    });

    it('自分のBuildingのみ返す', function () {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Building::factory(3)->create(['user_id' => $user->id]);
        Building::factory(2)->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)
            ->getJson('/api/building')
            ->assertSuccessful()
            ->assertJsonStructure([
                'buildings' => [
                    '*' => ['id', 'name', 'popularity', 'user_id'],
                ],
            ]);

        expect($response->json('buildings'))->toHaveCount(3);
    });

    it('Buildingが0件のとき空配列を返す', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson('/api/building')
            ->assertSuccessful();

        expect($response->json('buildings'))->toBeEmpty();
    });
});
