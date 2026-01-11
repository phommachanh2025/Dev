<?php

namespace App\Exceptions\Custom;

use Exception;
use Illuminate\Support\Facades\Log;

class DatabaseException extends Exception
{
    protected $message = 'Database operation failed';
    protected $code = 500;

    public function __construct($message = null, $code = 500, Exception $previous = null)
    {
        parent::__construct($message ?? $this->message, $code, $previous);

        // Log database errors for debugging
        Log::error('Database Error', [
            'message' => $this->getMessage(),
            'code' => $this->getCode(),
            'trace' => $this->getTraceAsString()
        ]);
    }

    public function render($request)
    {
        // Don't expose database details in production
        $userMessage = app()->environment('production')
            ? 'A database error occurred. Please try again later.'
            : $this->getMessage();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'error' => $userMessage,
                'code' => $this->getCode()
            ], $this->getCode());
        }

        return redirect()->back()->with('error', $userMessage);
    }
}
