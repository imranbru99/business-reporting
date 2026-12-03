<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReportingCrew extends Model
{
    protected $table = 'b0931_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'hours_week', 'review_on', 'overtime_ok'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
