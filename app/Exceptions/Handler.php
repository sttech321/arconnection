<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        if ($this->shouldReport($exception)) {
            $this->logExceptionWithContext($exception);
        }

        parent::report($exception);
    }

    /**
     * Log exception details to api or web channel for easier debugging.
     *
     * @param  \Exception  $exception
     * @return void
     */
    protected function logExceptionWithContext(Exception $exception)
    {
        $request = request();
        $channel = 'web';

        if ($request && ($request->is('api/*') || $request->is('oauth/*'))) {
            $channel = 'api';
        }

        $user = $request ? $request->user() : null;

        Log::channel($channel)->error($exception->getMessage(), [
            'exception' => get_class($exception),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'method' => $request ? $request->method() : null,
            'url' => $request ? $request->fullUrl() : null,
            'path' => $request ? $request->path() : null,
            'user_id' => $user ? $user->id : null,
            'user_email' => $user ? $user->email : null,
        ]);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {
        return parent::render($request, $exception);
    }
}
