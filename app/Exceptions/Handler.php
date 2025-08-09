<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Throwable;

class Handler extends ExceptionHandler
{
    // ...existing code...

    public function render($request, Throwable $exception)
    {
        // If the request expects JSON (API route), return a JSON error response in BaseController's sendError format
        if ($request->expectsJson()) {
            $status = 500;
            $message = 'Server Error';
            $errorMessages = [];

            // Handle unique constraint violation (PostgreSQL 23505)
            if ($exception instanceof \Illuminate\Database\QueryException && $exception->getCode() === '23505') {
                $status = 409;
                $message = 'A translation with this key, locale, and context already exists.';
            } else {
                // Handle specific exception types if needed
                if (method_exists($exception, 'getStatusCode')) {
                    $status = $exception->getStatusCode();
                }
                if (method_exists($exception, 'getMessage')) {
                    $message = $exception->getMessage();
                }
            }

            $response = [
                'success' => false,
                'message' => $message,
            ];
            if (!empty($errorMessages)) {
                $response['data'] = $errorMessages;
            }
            return response()->json($response, $status);
        }
        return parent::render($request, $exception);
    }
}
