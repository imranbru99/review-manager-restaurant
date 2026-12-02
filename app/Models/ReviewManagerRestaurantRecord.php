<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerRestaurantRecord extends Model
{
    protected $table = 'b0122_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'quantity_count', 'tax_amount', 'source_name'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
