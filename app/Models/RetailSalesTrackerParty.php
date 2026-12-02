<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesTrackerParty extends Model
{
    protected $table = 'b0007_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'open_balance', 'window_start'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'open_balance' => 'decimal:2', 'window_start' => 'datetime'];
}
