<?php

use App\Services\ItemService;

beforeEach(function () {
    ItemService::_clear();
});

it('health', function () {
    $res = $this->getJson('/api/health');
    $res->assertOk();
    $res->assertJson(['ok' => true]);
});

it('CRUD lifecycle', function () {
    $createRes = $this->postJson('/api/v1/items', ['name' => 'A', 'description' => 'B']);
    $createRes->assertStatus(201);

    $id = $createRes->json('item.id');
    expect($id)->not->toBeEmpty();

    $getRes = $this->getJson("/api/v1/items/{$id}");
    $getRes->assertOk();
    $getRes->assertJsonPath('item.name', 'A');

    $patchRes = $this->patchJson("/api/v1/items/{$id}", ['description' => 'C']);
    $patchRes->assertOk();
    $patchRes->assertJsonPath('item.description', 'C');

    $listRes = $this->getJson('/api/v1/items');
    $listRes->assertOk();
    $listRes->assertJsonCount(1, 'items');

    $delRes = $this->deleteJson("/api/v1/items/{$id}");
    $delRes->assertNoContent();

    $afterDelRes = $this->getJson("/api/v1/items/{$id}");
    $afterDelRes->assertNotFound();
});
