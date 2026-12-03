<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EngineerJobManagerCrew extends Model
{
    protected $table = 'b0648_crew';

    protected $fillable = ['role_title', 'shift_name', 'phone_no', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = [];
}
