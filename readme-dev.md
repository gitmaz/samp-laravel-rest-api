# Developer Notes - Laravel REST API

## Core Snippets

```php
// routes/api.php
Route::prefix('v1')->group(function () {
    Route::apiResource('items', ItemController::class);
});
```

```php
// app/Http/Requests/Api/V1/StoreItemRequest.php
public function rules(): array
{
    return [
        'name'  => ['required', 'string', 'min:1', 'max:200'],
        'price' => ['sometimes', 'nullable', 'numeric', 'min:0'],
    ];
}
```

```php
// app/Http/Middleware/AddRequestId.php
$requestId = $request->header('X-Request-Id') ?: (string) Str::uuid();
$response->headers->set('X-Request-Id', $requestId);
```

## Why It Matters

- `apiResource` keeps CRUD routing compact and consistent.
- FormRequest ensures only validated payload reaches service logic.
- Request ID and centralized error shape improve API operability.

## Test Mapping

- `ItemApiTest` validates health and full CRUD lifecycle.
- Error handling assertions map to validation and not-found paths.
