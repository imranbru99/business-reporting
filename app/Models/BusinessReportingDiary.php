<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReportingDiary extends Model
{
    protected $table = 'b0931_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'entry_body', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date'];
}
