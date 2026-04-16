<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [];

    protected $dontFlash = ['current_password', 'password', 'password_confirmation'];

    public function register(): void
    {
        $this->renderable(function (Throwable $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return $this->toJsonError($e, $request);
            }
        });
    }

    private function toJsonError(Throwable $e, $request): JsonResponse
    {
        if ($e instanceof ValidationException) {
            return response()->json([
                'error' => [
                    'code'      => 'VALIDATION_ERROR',
                    'message'   => 'Request validation failed.',
                    'details'   => $e->errors(),
                    'requestId' => $request->header('X-Request-Id'),
                ],
            ], 422);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'error' => [
                    'code'      => 'UNAUTHENTICATED',
                    'message'   => 'Unauthenticated.',
                    'requestId' => $request->header('X-Request-Id'),
                ],
            ], 401);
        }

        $status  = $e instanceof HttpException ? $e->getStatusCode() : 500;
        $code    = $status >= 500 ? 'INTERNAL_ERROR' : 'REQUEST_ERROR';
        $message = $status >= 500 ? 'Unexpected error.' : $e->getMessage();

        return response()->json([
            'error' => [
                'code'      => $code,
                'message'   => $message,
                'requestId' => $request->header('X-Request-Id'),
            ],
        ], $status);
    }
}
