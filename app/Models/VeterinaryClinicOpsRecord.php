<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeterinaryClinicOpsRecord extends Model
{
    protected $table = 'b0838_record';

    protected $fillable = ['job_title', 'booked_for', 'qty_done', 'money_amount', 'tax_amount', 'approved_flag'];

    protected $casts = ['booked_for' => 'datetime', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
