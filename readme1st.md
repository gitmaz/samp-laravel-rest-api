# samp-laravel-rest-api

Laravel 11 implementation of **Design #3 - Scalable REST API**.

## Setup

```bash
cd maz/laravel/samp-laravel-rest-api
composer install
cp .env.example .env
php artisan key:generate
```

## Run

```bash
php artisan serve --port=8000
```

## API Highlights

- `GET /api/health`
- `GET /api/v1/items`
- `POST /api/v1/items`
- `GET /api/v1/items/{id}`
- `PATCH /api/v1/items/{id}`
- `DELETE /api/v1/items/{id}`
- Validation errors return `{ error: { code, message, details, requestId } }`

## Test Matrix

| Scope | Command | Expected |
|---|---|---|
| Full suite | `composer test` | All tests pass |
| Deep parity (REST CRUD) | `vendor/bin/pest --filter="ItemApiTest"` | Health + CRUD lifecycle assertions pass |

## Notes

- Uses request-id middleware and centralized JSON error handling.
- Intended as the Laravel parity sample for `maz/nodejs/samp-node-rest-api`.
