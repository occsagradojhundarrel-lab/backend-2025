<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FarmParcel extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_profile_id',
        'sector_id',
        'parcel_number',
        'barangay',
        'farm_area',
        'tenure_type',
        'landowner_name',
        'ownership_document_number',
        'is_ancestral_domain',
        'is_agrarian_reform_beneficiary',
        'farm_type',
        'is_organic_practitioner',
        'remarks'
    ];

    protected $casts = [
        'farm_area' => 'decimal:2',
        'is_ancestral_domain' => 'boolean',
        'is_agrarian_reform_beneficiary' => 'boolean',
        'is_organic_practitioner' => 'boolean'
    ];

    // Relationships
    public function farmProfile()
    {
        return $this->belongsTo(FarmProfile::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
}