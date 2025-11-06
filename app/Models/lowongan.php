<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    protected $table = 'lowongan';
    
    protected $fillable = [
        'title',
        'company',
        'location',
        'salary',
        'job_type',
        'description',
        'requirements',
        'contact_email'
    ];
}
