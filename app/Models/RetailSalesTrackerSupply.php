<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesTrackerSupply extends Model
{
    protected $table = 'b0007_supply';

    protected $fillable = ['supplier_name', 'item_name', 'last_cost', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
