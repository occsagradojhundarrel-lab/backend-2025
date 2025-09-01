<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'document_type',
        'user_id',
        'beneficiary_id',
        'description'
    ];

    protected $casts = [
        'file_size' => 'integer'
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
}