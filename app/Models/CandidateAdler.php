<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateAdler extends Model
{
    protected $fillable = [
        'job_name', 'name', 'mobile', 'phone', 'email', 'marital_status', 'gender',
        'address', 'street1', 'street2', 'city', 'zip', 'state', 'country',
        'lastemployer', 'skills', 'qualification', 'e_years', 'e_month',
        'lastjobtitle', 'noticeperiod', 'currentsalary', 'expected_salary', 'resume', 'mode_of_work'
    ];
}
