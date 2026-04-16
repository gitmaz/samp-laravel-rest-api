<?php

use App\Services\ItemService;

it('ItemService class exists', function () {
    expect(class_exists(ItemService::class))->toBeTrue();
});

