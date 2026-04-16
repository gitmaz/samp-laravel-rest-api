# Features — Design #3: Scalable REST API (Laravel)

> Source: `maz/nodejs/nodejs-interview-amnd-design-samples.txt` — Design #3 section.

## Requirements implemented

- **CRUD resource**: `GET/POST /api/v1/items`, `GET/PATCH/DELETE /api/v1/items/{id}`
- **FormRequest validation**: `StoreItemRequest` / `UpdateItemRequest` with typed rules
- **API Resources**: `ItemResource` transforms internal representation to camelCase JSON
- **Centralized error handling**: `Handler` converts all exceptions to consistent `{ error: { code, message, requestId } }` JSON
- **Request ID middleware**: `AddRequestId` injects `X-Request-Id` on every request/response
- **Health endpoint**: `GET /api/health` → `{ "ok": true }`
- **In-memory service**: `ItemService` (swap with Eloquent model for persistence)
- **Testing**: Pest feature tests cover full CRUD lifecycle and validation errors
- **Production ready**: listens on `PORT` env; compatible with `cloud-serve.sh --repoType php`
