<?php

namespace App\Exceptions\Custom;

use Exception;

class UnauthorizedActionException extends Exception
{
    protected $message = 'You are not authorized to perform this action';
    protected $code = 403;

    public function __construct($message = null, $code = 403)
    {
        parent::__construct($message ?? $this->message, $code);
    }

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'error' => $this->getMessage(),
                'code' => $this->getCode()
            ], $this->getCode());
        }

        return redirect()->back()->with('error', $this->getMessage());
    }
}
