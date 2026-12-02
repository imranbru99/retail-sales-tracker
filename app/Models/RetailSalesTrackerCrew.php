<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSalesTrackerCrew extends Model
{
    protected $table = 'b0007_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'review_on', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
