<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'riskassessment_id',
        'completed_by_name',
        'completed_by_id',
        'completed_by_contact_number',
        'client_id',
        'job_id',
        'site_address',
        'expiry_date', 
        'signed',
        'risk_data',
        'worker_data',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'risk_assessment_user')
                    ->withPivot('signed')
                    ->withTimestamps();
    }
}
