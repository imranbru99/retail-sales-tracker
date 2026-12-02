<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesTrackerDiary extends Model
{
    protected $table = 'b0007_diary';

    protected $fillable = ['entry_title', 'happened_on', 'follow_up_on', 'witness_name', 'attachment_ref', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
