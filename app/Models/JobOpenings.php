<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOpenings extends Model
{
    protected $table = 'job_openings'; 

    protected $fillable = [
        'name',
        'max_exp',
        'min_exp',
        'industry',
        'location',
        'position',
        'description',
        'salary',
        'status',
        'created_at'
    ];
}
