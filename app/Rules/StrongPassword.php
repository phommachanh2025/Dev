<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $minLength = config('app.min_password_length', 8);
        $requireComplexity = config('app.require_password_complexity', true);

        // Check minimum length
        if (strlen($value) < $minLength) {
            $fail("The {$attribute} must be at least {$minLength} characters.");
            return;
        }

        // Check complexity requirements if enabled
        if ($requireComplexity) {
            $hasUppercase = preg_match('/[A-Z]/', $value);
            $hasLowercase = preg_match('/[a-z]/', $value);
            $hasNumber = preg_match('/[0-9]/', $value);
            $hasSpecial = preg_match('/[^A-Za-z0-9]/', $value);

            if (!$hasUppercase) {
                $fail("The {$attribute} must contain at least one uppercase letter.");
                return;
            }

            if (!$hasLowercase) {
                $fail("The {$attribute} must contain at least one lowercase letter.");
                return;
            }

            if (!$hasNumber) {
                $fail("The {$attribute} must contain at least one number.");
                return;
            }

            if (!$hasSpecial) {
                $fail("The {$attribute} must contain at least one special character.");
                return;
            }
        }
    }
}
