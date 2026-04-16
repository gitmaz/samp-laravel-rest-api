<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreItemRequest;
use App\Http\Requests\Api\V1\UpdateItemRequest;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;

class ItemController extends Controller
{
    public function __construct(private readonly ItemService $service) {}

    public function index(): JsonResponse
    {
        return response()->json(['items' => $this->service->all()]);
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = $this->service->create($request->validated());
        return response()->json(['item' => $item], 201);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(['item' => $this->service->findOrFail($id)]);
    }

    public function update(UpdateItemRequest $request, string $id): JsonResponse
    {
        return response()->json(['item' => $this->service->update($id, $request->validated())]);
    }

    public function destroy(string $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->noContent();
    }
}
