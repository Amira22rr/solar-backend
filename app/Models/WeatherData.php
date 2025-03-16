<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherData extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'city',
        'temperature',
        'humidity',
        'cloud_coverage',
        'wind_speed',
        'solar_radiation',
        'sunshine_duration'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
