<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use Auditable, HasFactory;

    protected $fillable = [
        'user_id', 'employee_code', 'full_name', 'email', 'phone',
        'bank_name', 'bank_address', 'account_number', 'ifsc_code', 'pan_number', 'aadhaar_number', 'payment_mode',
        'work_start_time', 'work_end_time', 'working_hours', 'weekly_off_day',
        'attendance_source', 'attendance_radius_meter', 'tracking_enabled', 'tracking_hours',
        'basic_salary', 'hra', 'other_allowances', 'deductions', 'net_salary',
        'date_of_joining', 'position', 'department', 'reporting_to', 'status', 'status_change_pending',
        'profile_photo', 'other_allowances_json','branch_id','office_branch_id','delay_time','blood_group',

        // Document Fields
        'cv', 'offer_letter', 'aadhaar_front', 'aadhaar_back',
        'pan_card', 'marksheet', 'certificate', 'passbook',
        'photo', 'other_document','signature','experience_letter','document_verified','company_id','employee_type','employee_duration_months','date_of_birth','anniversary_date','special_terms'
    ];

     protected $casts = [
        'other_allowances' => 'decimal:2',
        'tracking_enabled' => 'boolean',
        'tracking_hours' => 'decimal:2',
        'employee_duration_months' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'reporting_to');
    }
public function branch()
{
    return $this->belongsTo(Branch::class);
}
public function officeBranch()
{
    return $this->belongsTo(OfficeBranch::class, 'office_branch_id');
}
public function salaryStructure()
{
    return $this->hasOne(SalaryStructure::class);
}
public function payrollAdjustments()
{
    return $this->hasMany(PayrollAdjustment::class);
}
    public function attendances() {
        return $this->hasMany(AttendanceDetail::class, 'employee_id', 'user_id');
    }
    public function reportingUser()
    {
        return $this->belongsTo(User::class, 'reporting_to');
    }
    public function statusLogs()
    {
        return $this->hasMany(\App\Models\EmployeeStatusLog::class);
    }

    public function latestStatusLog()
    {
        return $this->hasOne(\App\Models\EmployeeStatusLog::class)->latestOfMany();
    }

    /**
     * Is this employee "active" for payroll & dashboard purposes?
     */
    public function isActive(): bool
    {
        return !in_array($this->status, \App\Models\EmployeeStatusLog::inactiveStatuses());
    }

    public function scopeActive($query)
    {
        return $query->where(function ($query) {
            $query->whereNotIn('status', EmployeeStatusLog::inactiveStatuses())
                ->orWhereNull('status');
        });
    }

}
