<?php

namespace App\Exceptions\Custom;

use Exception;

class ValidationException extends Exception
{
    protected $errors;
    protected $message = 'Validation failed';
    protected $code = 422;

    public function __construct($errors = [], $message = null, $code = 422)
    {
        $this->errors = $errors;
        parent::__construct($message ?? $this->message, $code);
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(),
                'errors' => $this->errors,
                'code' => $this->getCode()
            ], $this->getCode());
        }

        return redirect()->back()
            ->withErrors($this->errors)
            ->withInput()
            ->with('error', $this->getMessage());
    }
}
