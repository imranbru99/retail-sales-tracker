<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesTrackerRecord extends Model
{
    protected $table = 'b0007_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'reference_code', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
