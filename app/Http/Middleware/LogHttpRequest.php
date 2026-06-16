<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogHttpRequest
{
    /**
     * Sensitive request keys that must never appear in logs.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'password_confirmation',
        'client_secret',
        'refresh_token',
        'access_token',
        'token',
        'PASSPORT_PRIVATE_KEY',
        'PASSPORT_PUBLIC_KEY',
        'STRIPE_SECRET',
        'AWS_SECRET_ACCESS_KEY',
    ];

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! env('LOG_HTTP_REQUESTS', true)) {
            return $next($request);
        }

        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        $start = microtime(true);

        $inputSnapshot = null;
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            $inputSnapshot = $this->captureInput($request);
        }

        $response = $next($request);

        $this->logRequest($request, $response->getStatusCode(), microtime(true) - $start, $inputSnapshot);

        return $response;
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function shouldSkip(Request $request)
    {
        return $request->is(
            '_debugbar/*',
            'favicon.ico',
            'css/*',
            'js/*',
            'images/*',
            'fonts/*'
        );
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $status
     * @param  float  $durationSeconds
     * @param  array|null  $inputSnapshot
     * @return void
     */
    protected function logRequest(Request $request, $status, $durationSeconds, $inputSnapshot = null)
    {
        $channel = $this->resolveChannel($request);
        $durationMs = round($durationSeconds * 1000, 2);
        $user = $request->user();
        $route = $request->route();

        $context = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'route' => $route ? ($route->getName() ?: $route->uri()) : null,
            'ip' => $request->ip(),
            'user_id' => $user ? $user->id : null,
            'user_email' => $user ? $user->email : null,
            'status' => $status,
            'duration_ms' => $durationMs,
        ];

        if ($inputSnapshot !== null) {
            $context['input'] = $inputSnapshot;
        }

        if ($status >= 500) {
            $level = 'error';
        } elseif ($status >= 400) {
            $level = 'warning';
        } else {
            $level = 'info';
        }

        Log::channel($channel)->log(
            $level,
            sprintf(
                '[%s] %s %s → %s (%sms)',
                strtoupper($channel),
                $request->method(),
                $request->path(),
                $status,
                $durationMs
            ),
            $context
        );
    }

    /**
     * Capture request input before controllers move/delete uploaded temp files.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function captureInput(Request $request)
    {
        $input = $request->input();

        foreach ($this->hidden as $hidden) {
            unset($input[$hidden]);
        }

        foreach ($request->allFiles() as $key => $file) {
            $input[$key] = $this->describeUploadedFile($file);
        }

        return $this->redact($input);
    }

    /**
     * @param  mixed  $file
     * @return string|array
     */
    protected function describeUploadedFile($file)
    {
        if (is_array($file)) {
            return array_map([$this, 'describeUploadedFile'], $file);
        }

        if (! $file || ! $file->isValid()) {
            return '[FILE: invalid or missing]';
        }

        return sprintf(
            '[FILE: %s, %s bytes, %s]',
            $file->getClientOriginalName(),
            $file->getSize(),
            $file->getClientMimeType()
        );
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function resolveChannel(Request $request)
    {
        if ($request->is('api/*') || $request->is('oauth/*')) {
            return 'api';
        }

        return 'web';
    }

    /**
     * @param  array  $data
     * @return array
     */
    protected function redact(array $data)
    {
        $redacted = [];

        foreach ($data as $key => $value) {
            if ($this->isHiddenKey($key)) {
                $redacted[$key] = '[REDACTED]';
                continue;
            }

            if (is_array($value)) {
                $redacted[$key] = $this->redact($value);
                continue;
            }

            $redacted[$key] = $value;
        }

        return $redacted;
    }

    /**
     * @param  string  $key
     * @return bool
     */
    protected function isHiddenKey($key)
    {
        $key = strtolower($key);

        foreach ($this->hidden as $hidden) {
            if ($key === strtolower($hidden)) {
                return true;
            }
        }

        return false;
    }
}
