<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAccountingDiary extends Model
{
    protected $table = 'b0291_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'witness_name', 'attachment_ref', 'minutes_spent', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_at' => 'datetime'];
}
