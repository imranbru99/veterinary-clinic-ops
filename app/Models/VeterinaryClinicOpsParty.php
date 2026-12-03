<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeterinaryClinicOpsParty extends Model
{
    protected $table = 'b0838_party';

    protected $fillable = ['account_name', 'contact_name', 'quantity_count', 'window_start', 'approved_flag', 'sequence_no'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
