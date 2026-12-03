<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeterinaryClinicOpsCrew extends Model
{
    protected $table = 'b0838_crew';

    protected $fillable = ['phone_no', 'review_on', 'badge_code', 'crew_note', 'language_name', 'hourly_rate'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
