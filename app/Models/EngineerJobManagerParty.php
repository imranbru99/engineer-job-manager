<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EngineerJobManagerParty extends Model
{
    protected $table = 'b0648_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'opened_on', 'location_name', 'source_name'];

    protected $casts = ['opened_on' => 'date'];
}
