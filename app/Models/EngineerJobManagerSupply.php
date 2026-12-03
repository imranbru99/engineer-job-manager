<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EngineerJobManagerSupply extends Model
{
    protected $table = 'b0648_supply';

    protected $fillable = ['item_name', 'sku_code', 'next_delivery', 'preferred', 'min_order', 'contract_until'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
