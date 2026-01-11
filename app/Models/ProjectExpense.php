<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'employee_id',
        'expense_category',
        'title',
        'description',
        'amount',
        'currency',
        'expense_date',
        'status',
        'approved_by',
        'approved_at',
        'approval_notes',
        'receipt_url',
        'invoice_number',
        'vendor_name',
        'is_billable',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
        'approved_at' => 'datetime',
        'is_billable' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeBillable($query)
    {
        return $query->where('is_billable', true);
    }

    public function approve($approvalNotes = null)
    {
        $this->status = 'approved';
        $this->approved_by = auth()->id();
        $this->approved_at = now();
        $this->approval_notes = $approvalNotes;
        $this->save();

        // Update project actual cost
        $this->project->actual_cost = $this->project->expenses()->approved()->sum('amount');
        $this->project->save();
    }

    public function reject($reason = null)
    {
        $this->status = 'rejected';
        $this->approved_by = auth()->id();
        $this->approved_at = now();
        $this->approval_notes = $reason;
        $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($expense) {
            $expense->created_by = auth()->id();
        });

        static::updating(function ($expense) {
            $expense->updated_by = auth()->id();
        });
    }
}
