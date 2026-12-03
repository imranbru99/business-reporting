<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReportingRecord extends Model
{
    protected $table = 'b0931_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'handler_name', 'window_end', 'renewal_on'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime', 'renewal_on' => 'date'];
}
