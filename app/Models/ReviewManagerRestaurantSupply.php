<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerRestaurantSupply extends Model
{
    protected $table = 'b0122_supply';

    protected $fillable = ['supplier_name', 'lead_days', 'next_delivery', 'contact_name', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
