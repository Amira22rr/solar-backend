<?php

namespace App\Models;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
     use HasApiTokens, HasFactory, Notifiable; 
    protected $fillable = ['name', 'email', 'password', 'city', 'role'];

    protected $hidden = ['password'];

    public function weatherData() {
        return $this->hasMany(WeatherData::class);
    }

    public function predictions() {
        return $this->hasMany(Prediction::class);
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }
}
