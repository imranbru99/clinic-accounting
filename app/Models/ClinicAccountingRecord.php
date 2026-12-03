<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAccountingRecord extends Model
{
    protected $table = 'b0291_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'clinical_note', 'tax_amount', 'condition_note'];

    protected $casts = ['fee_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
