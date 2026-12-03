<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeterinaryClinicOpsCash extends Model
{
    protected $table = 'b0838_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'due_on', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['receipt_sent' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
