<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $input = $request->all();
        
        array_walk_recursive($input, function (&$value, $key) {
            if (is_string($value)) {
                // Remove potential XSS vectors
                $value = $this->sanitize($value);
            }
        });
        
        $request->merge($input);
        
        return $next($request);
    }
    
    /**
     * Sanitize a string value.
     */
    protected function sanitize($value): string
    {
        // Remove null bytes
        $value = str_replace(chr(0), '', $value);
        
        // Remove control characters except tab, newline, carriage return
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value);
        
        // Trim whitespace
        $value = trim($value);
        
        // Convert HTML entities (but allow some safe ones)
        $allowed_tags = '<b><i><u><strong><em><br><p><a><ul><ol><li>';
        $value = strip_tags($value, $allowed_tags);
        
        // Remove potentially dangerous attributes
        $value = preg_replace('/\s*(?:on\w+|style|formaction)\s*=\s*["\'][^"\']*["\']/i', '', $value);
        
        // Remove javascript: and data: protocols
        $value = preg_replace('/(?:javascript|data|vbscript):[^"\']*["\']?/i', '', $value);
        
        return $value;
    }
}