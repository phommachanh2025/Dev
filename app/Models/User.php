<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'address',
        'role',
        'is_active',
        'profile_photo',
        'notes',
        'password_changed_at',
        'must_change_password',
        'failed_login_attempts',
        'locked_until',
        'two_factor_enabled',
        'two_factor_secret',
        'two_factor_recovery_codes',
        
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'hire_date' => 'date',
        'is_active' => 'boolean',
        'two_factor_confirmed_at' => 'datetime',
        'password_changed_at' => 'datetime',
        'must_change_password' => 'boolean',
        'failed_login_attempts' => 'integer',
        'locked_until' => 'datetime',
        'two_factor_enabled' => 'boolean',
        // Encrypted sensitive data - Already handled in TwoFactorAuthController
        // 'two_factor_secret' is manually encrypted/decrypted in the controller
        // 'two_factor_recovery_codes' is manually encrypted/decrypted in the controller
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function processedPayrolls()
    {
        return $this->hasMany(Payroll::class, 'processed_by');
    }

    public function approvedPayrolls()
    {
        return $this->hasMany(Payroll::class, 'approved_by');
    }

    public function uploadedDocuments()
    {
        return $this->hasMany(EmployeeDocument::class, 'uploaded_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isHRManager(): bool
    {
        return $this->role === 'hr_manager';
    }

    public function isHRStaff(): bool
    {
        return $this->role === 'hr_staff';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function canManage(): bool
    {
        return in_array($this->role, ['admin', 'hr_manager', 'manager']);
    }

    public function canManageHR(): bool
    {
        return in_array($this->role, ['admin', 'hr_manager', 'hr_staff']);
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function needsPasswordChange(): bool
    {
        return $this->must_change_password ||
            (!$this->password_changed_at ||
                $this->password_changed_at->diffInDays(now()) > 90);
    }

    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public function incrementFailedAttempts(): void
    {
        $this->increment('failed_login_attempts');

        $maxAttempts = config('auth.max_login_attempts', 5);
        if ($this->failed_login_attempts >= $maxAttempts) {
            $this->update([
                'locked_until' => now()->addMinutes(config('auth.lockout_duration', 15))
            ]);
        }
    }

    public function clearFailedAttempts(): void
    {
        $this->update([
            'failed_login_attempts' => 0,
            'locked_until' => null
        ]);
    }

    public function getPermissions()
    {
        return $this->roles()->with('permissions')->first()?->permissions ?? Permission::query();
    }
}
