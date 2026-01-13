<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration encrypts existing sensitive data in the employees table.
     * Fields encrypted: national_id, passport_number, bank_account_number, tax_id, social_security_number
     */
    public function up(): void
    {
        // Get all employees with sensitive data
        $employees = DB::table('employees')
            ->whereNotNull('national_id')
            ->orWhereNotNull('passport_number')
            ->orWhereNotNull('bank_account_number')
            ->orWhereNotNull('tax_id')
            ->orWhereNotNull('social_security_number')
            ->get();

        foreach ($employees as $employee) {
            $updates = [];

            // Encrypt national_id if exists and not already encrypted
            if ($employee->national_id && !$this->isEncrypted($employee->national_id)) {
                $updates['national_id'] = Crypt::encryptString($employee->national_id);
            }

            // Encrypt passport_number if exists and not already encrypted
            if ($employee->passport_number && !$this->isEncrypted($employee->passport_number)) {
                $updates['passport_number'] = Crypt::encryptString($employee->passport_number);
            }

            // Encrypt bank_account_number if exists and not already encrypted
            if ($employee->bank_account_number && !$this->isEncrypted($employee->bank_account_number)) {
                $updates['bank_account_number'] = Crypt::encryptString($employee->bank_account_number);
            }

            // Encrypt tax_id if exists and not already encrypted
            if ($employee->tax_id && !$this->isEncrypted($employee->tax_id)) {
                $updates['tax_id'] = Crypt::encryptString($employee->tax_id);
            }

            // Encrypt social_security_number if exists and not already encrypted
            if ($employee->social_security_number && !$this->isEncrypted($employee->social_security_number)) {
                $updates['social_security_number'] = Crypt::encryptString($employee->social_security_number);
            }

            // Update if there are fields to encrypt
            if (!empty($updates)) {
                DB::table('employees')
                    ->where('id', $employee->id)
                    ->update($updates);
            }
        }

        echo "\n✅ Encrypted sensitive data for " . $employees->count() . " employees\n";
    }

    /**
     * Reverse the migrations.
     *
     * This migration decrypts the encrypted data back to plain text.
     * WARNING: This should only be run in development/testing environments!
     */
    public function down(): void
    {
        // Get all employees
        $employees = DB::table('employees')
            ->whereNotNull('national_id')
            ->orWhereNotNull('passport_number')
            ->orWhereNotNull('bank_account_number')
            ->orWhereNotNull('tax_id')
            ->orWhereNotNull('social_security_number')
            ->get();

        foreach ($employees as $employee) {
            $updates = [];

            // Decrypt national_id if encrypted
            if ($employee->national_id && $this->isEncrypted($employee->national_id)) {
                try {
                    $updates['national_id'] = Crypt::decryptString($employee->national_id);
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }

            // Decrypt passport_number if encrypted
            if ($employee->passport_number && $this->isEncrypted($employee->passport_number)) {
                try {
                    $updates['passport_number'] = Crypt::decryptString($employee->passport_number);
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }

            // Decrypt bank_account_number if encrypted
            if ($employee->bank_account_number && $this->isEncrypted($employee->bank_account_number)) {
                try {
                    $updates['bank_account_number'] = Crypt::decryptString($employee->bank_account_number);
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }

            // Decrypt tax_id if encrypted
            if ($employee->tax_id && $this->isEncrypted($employee->tax_id)) {
                try {
                    $updates['tax_id'] = Crypt::decryptString($employee->tax_id);
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }

            // Decrypt social_security_number if encrypted
            if ($employee->social_security_number && $this->isEncrypted($employee->social_security_number)) {
                try {
                    $updates['social_security_number'] = Crypt::decryptString($employee->social_security_number);
                } catch (\Exception $e) {
                    // Skip if decryption fails
                }
            }

            // Update if there are fields to decrypt
            if (!empty($updates)) {
                DB::table('employees')
                    ->where('id', $employee->id)
                    ->update($updates);
            }
        }

        echo "\n⚠️  Decrypted sensitive data for " . $employees->count() . " employees\n";
    }

    /**
     * Check if a string is already encrypted
     */
    private function isEncrypted(?string $value): bool
    {
        if (empty($value)) {
            return false;
        }

        // Laravel encrypted strings start with "eyJpdiI6" (base64 encoded JSON)
        return str_starts_with($value, 'eyJpdiI6') || str_starts_with($value, 'eyJtYWMi');
    }
};
