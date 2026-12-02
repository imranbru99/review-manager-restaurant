<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerRestaurantParty extends Model
{
    protected $table = 'b0122_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'contact_name', 'opened_on'];

    protected $casts = ['opened_on' => 'date'];
}
