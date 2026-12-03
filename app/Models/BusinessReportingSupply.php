<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReportingSupply extends Model
{
    protected $table = 'b0931_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'last_cost', 'contact_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
