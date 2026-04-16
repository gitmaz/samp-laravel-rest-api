<?php

namespace App\Services;

use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * In-memory item store — swap for Eloquent model when a real DB is wired.
 */
class ItemService
{
    /** @var array<string, array<string, mixed>> */
    private static array $items = [];

    // Matches the Node.js test pattern: itemsService._clear().
    public static function _clear(): void
    {
        self::$items = [];
    }

    public function all(): array
    {
        return array_values(self::$items);
    }

    public function create(array $data): array
    {
        $id   = (string) Str::uuid();
        $now  = now()->toISOString();
        $item = array_merge($data, [
            'id'         => $id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        self::$items[$id] = $item;

        return $item;
    }

    public function findOrFail(string $id): array
    {
        return self::$items[$id] ?? throw new NotFoundHttpException("Item {$id} not found.");
    }

    public function update(string $id, array $data): array
    {
        $item = $this->findOrFail($id);
        $item = array_merge($item, $data, ['updated_at' => now()->toISOString()]);
        self::$items[$id] = $item;

        return $item;
    }

    public function delete(string $id): void
    {
        $this->findOrFail($id);
        unset(self::$items[$id]);
    }
}
