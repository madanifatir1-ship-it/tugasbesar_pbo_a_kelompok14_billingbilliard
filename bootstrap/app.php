<?php

use App\Exceptions\BilliardDomainException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Pure stateless REST API
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e): bool {
            return true;
        });

        $exceptions->render(function (BilliardDomainException $e, Request $request) {
            return response()->json($e->toArray(), $e->getHttpStatus());
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            return response()->json([
                'status' => false,
                'error_type' => 'VALIDATION_ERROR',
                'message' => 'Data input tidak valid. Periksa kembali field yang dikirim.',
                'details' => $e->errors(),
            ], 422);
        });

        $exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e, Request $request) {
            return response()->json([
                'status' => false,
                'error_type' => 'RESOURCE_NOT_FOUND',
                'message' => 'Resource atau endpoint API yang diminta tidak ditemukan.',
                'details' => [
                    'path' => $request->path(),
                    'method' => $request->method(),
                ],
            ], 404);
        });
    })->create();
