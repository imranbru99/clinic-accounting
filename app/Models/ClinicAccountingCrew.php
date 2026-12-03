<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAccountingCrew extends Model
{
    protected $table = 'b0291_crew';

    protected $fillable = ['station_name', 'skill_name', 'language_name', 'shift_name', 'hourly_rate', 'hours_week'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
