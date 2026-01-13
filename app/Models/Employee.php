<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\CacheService;
use Carbon\Carbon;


class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_code',
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'country_id',
        'province_id',
        'district_id',
        'province',
        'district',
        'date_of_birth',
        'gender',
        'national_id',
        'passport_number',
        'marital_status',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'hire_date',
        'probation_end_date',
        'employment_type',
        'job_title',
        'job_title_id',
        'employment_type_id',
        'department_id',
        'manager_id',
        'salary_amount',
        'salary_currency',
        'bank_account_number',
        'bank_name',
        'tax_id',
        'social_security_number',
        'status',
        'termination_date',
        'termination_reason',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'contract_end_date' => 'date',
        'probation_end_date' => 'date',
        'date_of_birth' => 'date',
        'termination_date' => 'date',
        'salary_amount' => 'decimal:2',
        // Encrypted sensitive data
        'national_id' => 'encrypted',
        'passport_number' => 'encrypted',
        'bank_account_number' => 'encrypted',
        'tax_id' => 'encrypted',
        'social_security_number' => 'encrypted',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    public function jobTitle()
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function payroll()
    {
        return $this->hasMany(Payroll::class);
    }

    public function performanceReviews()
    {
        return $this->hasMany(PerformanceReview::class);
    }

    public function reviewsAsReviewer()
    {
        return $this->hasMany(PerformanceReview::class, 'reviewer_id');
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
    }

    public function trainingEnrollments()
    {
        return $this->hasMany(TrainingEnrollment::class);
    }


    public function getTotalLeavesTakenAttribute()
    {
        return $this->leaveRequests()
            ->where('approval_status', 'approved')
            ->whereYear('start_date', now()->year)
            ->sum('days_requested');
    }

    public function getYearsOfServiceAttribute()
    {
        return $this->hire_date ? $this->hire_date->diffInYears(now()) : 0;
    }

    public function getMonthsWorkedAttribute()
    {
        return $this->hire_date ? $this->hire_date->diffInMonths(now()) : 0;
    }

    public function getIsOnProbationAttribute()
    {
        return $this->probation_end_date && $this->probation_end_date->isFuture();
    }

    /**
     * Leave balance relationships
     */
    public function leaveBalances()
    {
        return $this->hasMany(EmployeeLeaveBalance::class);
    }

    public function getCurrentYearLeaveBalance(int $leaveTypeId = null)
    {
        $query = $this->leaveBalances()->forYear(now()->year);

        if ($leaveTypeId) {
            $query->forLeaveType($leaveTypeId);
        }

        return $leaveTypeId ? $query->first() : $query->get();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByManager($query, $managerId)
    {
        return $query->where('manager_id', $managerId);
    }

    public function scopeByEmploymentType($query, $type)
    {
        return $query->where('employment_type', $type);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (!$employee->employee_code) {
                $employee->employee_code = 'EMP' . str_pad(
                    (Employee::max('id') ?? 0) + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });

        // Clear cache on model changes
        static::created(function ($employee) {
            CacheService::clearEmployeeCache();
        });

        static::updated(function ($employee) {
            CacheService::clearEmployeeCache();
        });

        static::deleted(function ($employee) {
            CacheService::clearEmployeeCache();
        });
    }
    public function getWorkExperienceAttribute()
    {
        if (!$this->hire_date) {
            return "ບໍ່ມີຂໍ້ມູນ";
        }

        $hireDate = Carbon::parse($this->hire_date);
        $now = Carbon::now();
        $diff = $hireDate->diff($now);

        return "{$diff->y} ປີ, {$diff->m} ເດືອນ, {$diff->d} ວັນ";
    }
}
