<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $table = 'applicants';
    
    protected $fillable = [
        'applicant_names',
        'national_names',
        'national_id',
        'email',
        'contact_number',
        'application_date'
    ];
    
    public function marks()
    {
        return $this->hasMany(Mark::class, 'applicant_names', 'applicant_names');
    }
}