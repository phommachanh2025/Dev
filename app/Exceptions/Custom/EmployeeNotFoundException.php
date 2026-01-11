<?php

namespace App\Exceptions\Custom;

use Exception;

class EmployeeNotFoundException extends Exception
{
    protected $message = 'Employee not found';
    protected $code = 404;

    public function __construct($message = null, $code = 404)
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
