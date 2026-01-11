<?php

namespace App\Exceptions\Custom;

use Exception;

class PayrollException extends Exception
{
    protected $message = 'Payroll operation failed';
    protected $code = 500;

    public function __construct($message = null, $code = 500)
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
