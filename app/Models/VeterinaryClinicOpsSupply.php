<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeterinaryClinicOpsSupply extends Model
{
    protected $table = 'b0838_supply';

    protected $fillable = ['currency_code', 'pack_qty', 'lead_days', 'preferred', 'contract_until', 'quality_ok'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
