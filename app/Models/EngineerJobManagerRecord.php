<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EngineerJobManagerRecord extends Model
{
    protected $table = 'b0648_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'due_on', 'tax_amount', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
