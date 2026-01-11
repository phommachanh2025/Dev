<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->canManage();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:50|regex:/^[a-zA-Zàáâãäèéêëìíîïòóôõöùúûü\s]+$/u',
            'last_name' => 'required|string|max:50|regex:/^[a-zA-Zàáâãäèéêëìíîïòóôõöùúûü\s]+$/u',
            'email' => 'required|email|unique:users,email|max:100',
            'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/',
            'password_confirmation' => 'required|same:password',
            'phone' => 'nullable|string|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:admin,hr_manager,hr_staff,manager,employee',
            'is_active' => 'boolean',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'first_name.regex' => 'First name can only contain letters and spaces.',
            'last_name.regex' => 'Last name can only contain letters and spaces.',
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'phone.regex' => 'Phone number format is invalid.',
            'password.min' => 'Password must be at least 8 characters long.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'first_name' => strip_tags(trim($this->first_name)),
            'last_name' => strip_tags(trim($this->last_name)),
            'email' => strtolower(trim($this->email)),
            'phone' => preg_replace('/[^+0-9\s\-\(\)]/', '', $this->phone ?? ''),
            'address' => strip_tags(trim($this->address ?? '')),
            'notes' => strip_tags(trim($this->notes ?? '')),
            'is_active' => (bool) $this->is_active,
        ]);
    }
}
