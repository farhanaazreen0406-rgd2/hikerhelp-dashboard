<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SosEvent extends Model
{
    protected $fillable = [
        'hiker_name',
        'trail_id',
        'latitude',
        'longitude',
        'status',
        'triggered_at',
    ];

    public function trail()
    {
        return $this->belongsTo(Trail::class);
    }
}