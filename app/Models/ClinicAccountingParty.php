<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAccountingParty extends Model
{
    protected $table = 'b0291_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'account_name', 'window_start'];

    protected $casts = ['balance_due' => 'decimal:2', 'window_start' => 'datetime'];
}
