<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    protected $table = 'marks';
    
    protected $fillable = [
        'applicant_names',
        'position_names',
        'score'
    ];
    
    public function applicant()
    {
        return $this->belongsTo(Applicant::class, 'applicant_names', 'applicant_names');
    }
    
    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class, 'position_names', 'position_name');
    }
}