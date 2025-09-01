<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RsbsaEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'beneficiary_id',
        'farm_profile_id',
        'application_reference_code',
        'enrollment_year',
        'enrollment_type',
        'application_status',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'rejection_reason',
        'coordinator_notes',
        'reviewed_by',
        'assigned_rsbsa_number',
        'rsbsa_number_assigned_at'
    ];

    protected $casts = [
        'enrollment_year' => 'integer',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'rsbsa_number_assigned_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function beneficiaryDetail()
    {
        return $this->belongsTo(BeneficiaryDetail::class, 'beneficiary_id');
    }

    public function farmProfile()
    {
        return $this->belongsTo(FarmProfile::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('application_status', $status);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('enrollment_year', $year);
    }
}