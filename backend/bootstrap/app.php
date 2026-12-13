<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
   
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            function (Request $request, \Throwable $e): bool {
                return $request->is('api/*')
                    || $request->expectsJson();
            }
        );

        $exceptions->render(
            function (\Throwable $e, Request $request) {

                if (!$request->is('api/*')) {
                    return null;
                }

                if ($e instanceof ValidationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validasi input gagal.',
                        'data' => null,
                        'errors' => $e->errors(),
                    ], 422);
                }

                if ($e instanceof AuthenticationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Autentikasi diperlukan atau token tidak valid.',
                        'data' => null,
                    ], 401);
                }

                $status = $e instanceof HttpExceptionInterface
                    ? $e->getStatusCode()
                    : 500;

                $message = match ($status) {
                    400 => 'Permintaan tidak valid.',
                    401 => 'Autentikasi diperlukan atau token tidak valid.',
                    403 => 'Anda tidak memiliki hak akses.',
                    404 => 'Data atau endpoint tidak ditemukan.',
                    405 => 'Metode HTTP tidak diizinkan.',
                    419 => 'Sesi telah berakhir.',
                    422 => 'Validasi input gagal.',
                    429 => 'Terlalu banyak percobaan. Silakan coba kembali.',
                    default => $status >= 500
                        ? 'Terjadi kesalahan pada server.'
                        : 'Permintaan gagal diproses.',
                };

                $headers = $e instanceof HttpExceptionInterface
                    ? $e->getHeaders()
                    : [];

                return response()->json([
                    'success' => false,
                    'message' => $message,
                    'data' => null,
                ], $status, $headers);
            }
        );

    })->create();

