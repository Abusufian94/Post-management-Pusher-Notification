<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use App\Exceptions\ApiException;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckPermission;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
         then: function () {
            Route::middleware('web')
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));
        }
    )
     ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'auth:sanctum' => \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'admin' => \App\Http\Middleware\IsAdmin::class,
            'activity' => \App\Http\Middleware\LogUserActivity::class,
            'user' => \App\Http\Middleware\IsUser::class,
            'role'       => CheckRole::class,
            'permission' => CheckPermission::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // $exceptions->render(function (ApiException $e, Request $request) {
        //     if (app()->environment('testing')) {
        //         return response()->json([
        //             'status' => 'error',
        //             'error' => $e->getError(),
        //             'message' => $e->getMessage(),
        //             'code' => $e->getCode(),
        //             'details' => $e->getDetails(),
        //             'new'=>'newline for testing',
        //         ], $e->getCode());
        //     }

        //     Log::error($e->getMessage(), ['exception' => $e]);

        //     return response()->json([
        //         'status' => 'error',
        //         'error' => $e->getError(),
        //         'message' => $e->getMessage(),
        //         'code' => $e->getCode(),
        //         'details' => $e->getDetails(),
        //     ], $e->getCode());
        // });

            // $exceptions->render(function (ValidationException $e, Request $request) {
            //     return response()->json([
            //         'status' => 'error',
            //         'error' => 'validation_failed',
            //         'message' => $e->getMessage(),
            //         'code' => 422,
            //         'details' => $e->errors(),
            //     ], 422);
            // });

        // $exceptions->render(function (AuthenticationException $e, Request $request) {
        //     if ($request->expectsJson()) {
        //     // Your custom structured JSON for API endpoints
        //     return response()->json([
        //         'status' => 'error',
        //         'error' => 'unauthenticated',
        //         'message' => $e->getMessage(),
        //         'code' => 401,
        //         'details' => [],
        //     ], 401);
        // }

        // // For web routes: Redirect to login
        // return redirect()->guest(route('admin.login'));
        // });
    })->create();
