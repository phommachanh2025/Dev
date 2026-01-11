<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->canManageHR();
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
            'email' => 'required|email|unique:employees,email|max:100',
            'phone' => 'nullable|string|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',
            'address' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:50',
            'district' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date|before:today|after:1900-01-01',
            'gender' => 'nullable|in:male,female,other',
            'national_id' => 'nullable|string|max:20|unique:employees,national_id',
            'passport_number' => 'nullable|string|max:20|unique:employees,passport_number',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20|regex:/^[+]?[0-9\s\-\(\)]+$/',
            'emergency_contact_relationship' => 'nullable|string|max:50',
            'hire_date' => 'required|date|after_or_equal:2000-01-01|before_or_equal:today',
            'probation_end_date' => 'nullable|date|after:hire_date',
            'employment_type' => 'required|in:full_time,part_time,contract,intern',
            'job_title' => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'manager_id' => 'nullable|exists:employees,id',
            'salary_amount' => 'required|numeric|min:0|max:999999999.99',
            'salary_currency' => 'required|in:LAK,USD,THB',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:100',
            'tax_id' => 'nullable|string|max:20|unique:employees,tax_id',
            'social_security_number' => 'nullable|string|max:20|unique:employees,social_security_number',
            'status' => 'required|in:active,inactive,terminated',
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
            'phone.regex' => 'Phone number format is invalid.',
            'emergency_contact_phone.regex' => 'Emergency contact phone format is invalid.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'date_of_birth.after' => 'Date of birth must be after 1900-01-01.',
            'hire_date.after_or_equal' => 'Hire date must be after or equal to 2000-01-01.',
            'probation_end_date.after' => 'Probation end date must be after hire date.',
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
        ]);
    }
}
