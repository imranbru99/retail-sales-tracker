<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesTrackerCash extends Model
{
    protected $table = 'b0007_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'tax_amount', 'money_state', 'money_note'];

    protected $casts = ['due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
