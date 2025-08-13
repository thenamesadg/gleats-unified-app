<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; 

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable; 
    
    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'phone', 
        'mobile', 
        'address', 
        'role'
    ];

    protected $hidden = ['password'];

    public function jobs()
    {
        return $this->hasMany(Job::class, 'employee_id');
    }

    public function riskAssessments()
    {
        return $this->belongsToMany(RiskAssessment::class, 'risk_assessment_user')
                    ->withPivot('signed')
                    ->withTimestamps();
    }

    public function SWMS()
    {
        return $this->belongsToMany(SWMS::class, 'swms_user')
                    ->withPivot('signed')
                    ->withTimestamps();
    }

    public function licenses()
    {
        return $this->hasMany(License::class);
    }
}
