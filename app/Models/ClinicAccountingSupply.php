<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicAccountingSupply extends Model
{
    protected $table = 'b0291_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'contact_name', 'contract_until', 'tax_number', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
