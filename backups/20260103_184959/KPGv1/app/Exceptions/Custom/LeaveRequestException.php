<?php

namespace App\Exceptions\Custom;

use Exception;

class LeaveRequestException extends Exception
{
    protected $message = 'Leave request operation failed';
    protected $code = 400;

    public function __construct($message = null, $code = 400)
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
