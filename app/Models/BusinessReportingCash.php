<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReportingCash extends Model
{
    protected $table = 'b0931_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'due_on', 'receipt_sent', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'receipt_sent' => 'boolean'];
}
