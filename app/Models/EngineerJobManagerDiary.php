<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EngineerJobManagerDiary extends Model
{
    protected $table = 'b0648_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_on', 'happened_at', 'entry_body', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
