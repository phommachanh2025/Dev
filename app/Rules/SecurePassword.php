<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SecurePassword implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('The :attribute must be a string.');
            return;
        }

        // Check minimum length
        if (strlen($value) < 8) {
            $fail('The :attribute must be at least 8 characters long.');
            return;
        }

        // Check for at least one lowercase letter
        if (!preg_match('/[a-z]/', $value)) {
            $fail('The :attribute must contain at least one lowercase letter.');
            return;
        }

        // Check for at least one uppercase letter
        if (!preg_match('/[A-Z]/', $value)) {
            $fail('The :attribute must contain at least one uppercase letter.');
            return;
        }

        // Check for at least one number
        if (!preg_match('/\d/', $value)) {
            $fail('The :attribute must contain at least one number.');
            return;
        }

        // Check for at least one special character
        if (!preg_match('/[@$!%*?&]/', $value)) {
            $fail('The :attribute must contain at least one special character (@$!%*?&).');
            return;
        }

        // Check for common weak passwords
        $commonPasswords = [
            'password', 'password123', '123456', '123456789', 'qwerty',
            'abc123', 'password1', 'admin123', 'welcome123', 'changeme'
        ];

        if (in_array(strtolower($value), $commonPasswords)) {
            $fail('The :attribute is too common. Please choose a stronger password.');
            return;
        }

        // Check for sequential characters
        if (preg_match('/(?:012|123|234|345|456|567|678|789|890|abc|bcd|cde|def|efg|fgh|ghi|hij|ijk|jkl|klm|lmn|mno|nop|opq|pqr|qrs|rst|stu|tuv|uvw|vwx|wxy|xyz)/i', $value)) {
            $fail('The :attribute should not contain sequential characters.');
            return;
        }

        // Check for repeated characters (more than 2 in a row)
        if (preg_match('/(.)\1{2,}/', $value)) {
            $fail('The :attribute should not contain more than 2 repeated characters in a row.');
            return;
        }
    }
}