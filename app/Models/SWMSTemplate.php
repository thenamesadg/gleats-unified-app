<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SWMSTemplate extends Model
{
    use HasFactory;

    protected $table = 'swms_template';
    
    protected $fillable = [
        'template_structure',
        'created_by',
        'swms_template_id',
        'title',
        'description'
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function swms()
    {
        return $this->hasMany(SWMS::class, 'swms_template_id');
    }
}