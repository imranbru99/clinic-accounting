<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAccountingCash extends Model
{
    protected $table = 'b0291_cash';

    protected $fillable = ['currency_code', 'issued_on', 'due_on', 'tax_amount', 'paid_amount', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
