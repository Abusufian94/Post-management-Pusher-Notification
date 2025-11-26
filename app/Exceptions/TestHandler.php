<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $e)
    {
        // Force JSON for API routes
        if ($request->expectsJson() || $request->is('api/*')) {

            // ApiException
            if ($e instanceof ApiException) {
                return response()->json([
                    'status' => 'error',
                    'error' => $e->getError(),
                    'message' => $e->getMessage(),
                    'details' => $e->getDetails(),
                ], $e->getCode() ?: 400);
            }

            // Validation errors
            if ($e instanceof ValidationException) {
                return response()->json([
                    'status' => 'error',
                    'error' => 'validation_failed',
                    'message' => $e->getMessage(),
                    'details' => $e->errors(),
                ], 422);
            }

            // Authentication errors
            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'status' => 'error',
                    'error' => 'unauthenticated',
                    'message' => $e->getMessage(),
                    'details' => [],
                ], 401);
            }

            // Fallback for other exceptions
            return response()->json([
                'status' => 'error',
                'error' => 'server_error',
                'message' => $e->getMessage(),
                'details' => [],
            ], method_exists($e, 'getCode') && $e->getCode() > 0 ? $e->getCode() : 500);
        }

        // Non-API route fallback
        return parent::render($request, $e);
    }
}
