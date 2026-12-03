<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReportingParty extends Model
{
    protected $table = 'b0931_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'reference_code', 'money_amount', 'window_end'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
