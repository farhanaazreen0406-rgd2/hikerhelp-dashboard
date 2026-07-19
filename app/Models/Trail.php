<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trail extends Model
{
    protected $fillable = [
        'name',
        'district',
        'difficulty',
        'length_km',
        'elevation_gain',
        'risk_factors',
        'latitude',
        'longitude',
    ];
}