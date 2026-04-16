<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->resource['id'],
            'name'        => $this->resource['name'],
            'description' => $this->resource['description'] ?? null,
            'price'       => $this->resource['price'] ?? null,
            'createdAt'   => $this->resource['created_at'],
            'updatedAt'   => $this->resource['updated_at'],
        ];
    }
}
