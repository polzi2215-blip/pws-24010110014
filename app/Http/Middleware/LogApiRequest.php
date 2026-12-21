<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    // Key yang nilainya tidak boleh masuk log
    private const SENSITIVE = [
        'password', 'password_confirmation', 'token', 'access_token',
        'refresh_token', 'secret', 'api_key', 'authorization', 'cookie',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('api/*')) {
            return $next($request);
        }

        // ID unik per request
        $requestId = (string) Str::uuid();
        Context::add('request_id', $requestId);

        $response = $next($request);
        $response->headers->set('X-Request-Id', $requestId);

        return $response;
    }

    // Dijalankan setelah response terkirim
    public function terminate(Request $request, Response $response): void
    {
        if (! $request->is('api/*')) {
            return;
        }

        $status = $response->getStatusCode();
        $startedAt = $request->server('REQUEST_TIME_FLOAT');

        $context = [
            'method'      => $request->method(),
            'url'         => $request->fullUrl(),
            'status'      => $status,
            'duration_ms' => round((microtime(true) - $startedAt) * 1000),
            'ip'          => $request->ip(),
            'user_id'     => rescue(fn () => auth('api')->id(), null, false),
            'user_agent'  => $request->userAgent(),
            'input'       => $this->redact($request->all()),
        ];

        // Body response hanya dicatat untuk error klien (4xx).
        if ($status >= 400 && $status < 500) {
            $body = json_decode($response->getContent(), true) ?? [];
            $context['response'] = $this->redact($body);
        }

        $level = match (true) {
            $status >= 500 => 'error',
            $status >= 400 => 'warning',
            default        => 'info',
        };

        $message = "{$request->method()} /{$request->path()} {$status}";

        Log::channel('api')->log($level, $message, $context);
    }

    private function redact(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array(strtolower((string) $key), self::SENSITIVE, true)) {
                $data[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $data[$key] = $this->redact($value);
            }
        }

        return $data;
    }
}