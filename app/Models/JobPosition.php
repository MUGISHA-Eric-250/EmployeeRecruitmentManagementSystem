<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    protected $table = 'job_positions';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'position_name',
        'department',
        'required_qualifications',
        'description'
    ];
    
    public function marks()
    {
        return $this->hasMany(Mark::class, 'position_names', 'position_name');
    }
}