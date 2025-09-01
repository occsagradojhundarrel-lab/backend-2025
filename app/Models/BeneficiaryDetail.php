<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BeneficiaryDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'system_generated_rsbsa_number',
        'manual_rsbsa_number',
        'rsbsa_verification_status',
        'rsbsa_verification_notes',
        'rsbsa_verified_at',
        'rsbsa_verified_by',
        'barangay',
        'municipality',
        'province',
        'region',
        'contact_number',
        'emergency_contact_number',
        'birth_date',
        'place_of_birth',
        'sex',
        'civil_status',
        'name_of_spouse',
        'highest_education',
        'religion',
        'is_pwd',
        'has_government_id',
        'gov_id_type',
        'gov_id_number',
        'is_association_member',
        'association_name',
        'mothers_maiden_name',
        'is_household_head',
        'household_head_name',
        'profile_completion_status',
        'is_profile_verified',
        'verification_notes',
        'profile_verified_at',
        'profile_verified_by',
        'interview_status',
        'interviewed_at',
        'interviewed_by',
        'interview_notes',
        'data_source',
        'last_updated_by_beneficiary',
        'completion_tracking'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_pwd' => 'boolean',
        'is_household_head' => 'boolean',
        'is_profile_verified' => 'boolean',
        'rsbsa_verified_at' => 'datetime',
        'profile_verified_at' => 'datetime',
        'interviewed_at' => 'datetime',
        'last_updated_by_beneficiary' => 'datetime',
        'completion_tracking' => 'array'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rsbsaVerifiedBy()
    {
        return $this->belongsTo(User::class, 'rsbsa_verified_by');
    }

    public function profileVerifiedBy()
    {
        return $this->belongsTo(User::class, 'profile_verified_by');
    }

    public function interviewedBy()
    {
        return $this->belongsTo(User::class, 'interviewed_by');
    }

    public function farmProfiles()
    {
        return $this->hasMany(FarmProfile::class, 'beneficiary_id');
    }

    public function beneficiaryLivelihoods()
    {
        return $this->hasMany(BeneficiaryLivelihood::class, 'beneficiary_id');
    }

    public function rsbsaEnrollments()
    {
        return $this->hasMany(RsbsaEnrollment::class, 'beneficiary_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'beneficiary_id');
    }

    // Scopes
    public function scopeVerified($query)
    {
        return $query->where('is_profile_verified', true);
    }

    public function scopeByBarangay($query, $barangay)
    {
        return $query->where('barangay', $barangay);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('profile_completion_status', $status);
    }
}