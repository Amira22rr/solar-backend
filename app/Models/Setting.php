<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model {
    use HasFactory;

    protected $fillable = ['user_id', 'notification_preference', 'solar_panel_orientation'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}

