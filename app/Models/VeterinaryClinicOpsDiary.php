<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VeterinaryClinicOpsDiary extends Model
{
    protected $table = 'b0838_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'attachment_ref', 'public_flag', 'diary_note'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
