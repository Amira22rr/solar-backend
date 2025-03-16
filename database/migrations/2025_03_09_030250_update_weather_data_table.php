<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::table('weather_data', function (Blueprint $table) {
        // $table->float('humidity')->nullable();
        // $table->float('wind_speed')->nullable();
        // $table->float('solar_radiation')->nullable();
        // $table->float('sunshine_duration')->nullable();
    });
}

public function down() {
    Schema::table('weather_data', function (Blueprint $table) {
        $table->dropColumn(['humidity', 'wind_speed', 'solar_radiation', 'sunshine_duration']);
    });
}

};
