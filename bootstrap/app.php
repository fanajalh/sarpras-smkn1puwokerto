<?php

use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: env('TRUSTED_PROXIES', '127.0.0.1'));

        $trustedHostsRaw = trim((string) env('TRUSTED_HOSTS', ''));
        if ($trustedHostsRaw !== '') {
            $trustedHosts = array_values(array_filter(array_map('trim', explode(',', $trustedHostsRaw))));
            if ($trustedHosts !== []) {
                $middleware->trustHosts(at: fn (): array => $trustedHosts, subdomains: false);
            }
        }

        // Apply OWASP security headers globally so 404/405/500+ responses are also protected.
        $middleware->append(SecurityHeaders::class);

        $middleware->web(append: [
            EnsureUserIsActive::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->reportable(function (HttpExceptionInterface $exception): void {
            $status = $exception->getStatusCode();
            if (in_array($status, [403, 429], true)) {
                $request = request();
                Log::warning('security.http_denied', [
                    'status' => $status,
                    'method' => $request?->method(),
                    'path' => $request?->path(),
                    'ip' => $request?->ip(),
                    'user_id' => $request?->user()?->id,
                    'user_agent' => substr((string) $request?->userAgent(), 0, 200),
                ]);
            }
        });
    })->create();
