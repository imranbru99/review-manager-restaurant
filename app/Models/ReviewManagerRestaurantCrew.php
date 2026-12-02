<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerRestaurantCrew extends Model
{
    protected $table = 'b0122_crew';

    protected $fillable = ['crew_name', 'phone_no', 'active_crew', 'skill_name', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
