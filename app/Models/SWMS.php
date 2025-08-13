<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SWMS extends Model
{
    use HasFactory;

    protected $table = 'swms';

    protected $fillable = [
        'swms_id',
        'swms_template_id',
        'completed_by_id',
        'completed_by_name',
        'completed_by_contact_number',
        'client_id',
        'job_id',
        'site_address',
        'expiry_date',
        //'swms_title',
        //'swms_description',
        'signed',
        'swms_data',
        'worker_data',
    ];

    public function swmsTemplate()
    {
        return $this->belongsTo(SWMSTemplate::class, 'swms_template_id');
    }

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
        return $this->belongsToMany(User::class, 'swms_user', 'swms_id', 'user_id')
            ->withPivot('signed')
            ->withTimestamps();
    }
}