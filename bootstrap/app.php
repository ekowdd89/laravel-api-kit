<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Tymon\JWTAuth\Http\Middleware\Authenticate as JWTAuthenticate;
use Tymon\JWTAuth\Http\Middleware\AuthenticateAndRenew as JWTRefresh;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

use function Illuminate\Filesystem\join_paths;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\Alfabet\Middlewares\ForceJsonResponse::class);
        $middleware->alias([
            'jwt.auth' => JWTAuthenticate::class . ':api',
            'jwt.refresh' => JWTRefresh::class . ':api',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (Throwable $e, Request $request) {
            if ($request->expectsJson()) {
                if ($e instanceof AuthenticationException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => 'Unauthenticated.',
                        'error' => 'Authentication failed'
                    ], $e->getStatusCode());
                }
                if ($e instanceof UnauthorizedHttpException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => 'Unauthorized.',
                        'error' => $e->getMessage()
                    ], $e->getStatusCode());
                }
                if ($e instanceof HttpException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => $e->getMessage(),
                        'error' => get_class($e)
                    ], $e->getStatusCode());
                }
                if ($e instanceof ValidationException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => 400,
                        'message' => 'Validation failed',
                        'errors' => $e->errors(),
                    ], 400);
                }

                if ($e instanceof ModelNotFoundException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => 'Resource not found',
                        'error' => $e->getMessage()
                    ], 404);
                }
                if ($e instanceof NotFoundHttpException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => 'not found',
                        'error' => $e->getMessage()
                    ], 404);
                }
                if ($e instanceof TokenInvalidException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => 'Token is invalid',
                        'error' => $e->getMessage()
                    ], 401);
                }
                if ($e instanceof TokenExpiredException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Token has expired',
                        'error' => $e->getMessage()
                    ], 401);
                }
                if ($e instanceof JWTException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => 'Token not provided',
                        'error' => $e->getMessage()
                    ], 401);
                }
                if ($e instanceof AccessDeniedHttpException) {
                    return response()->json([
                        'success' => false,
                        'statusCode' => $e->getStatusCode(),
                        'message' => $e->getMessage(),
                        'error' => get_class($e)
                    ]);
                }
                return response()->json([
                    'success' => false,
                    'statusCode' => $e->getStatusCode(),
                    'message' => $e->getMessage(),
                    'error' => get_class($e)
                ], 500);
            }
        });
    })->create();
$app->useAppPath(join_paths(dirname(__DIR__), 'src'));
return $app;
