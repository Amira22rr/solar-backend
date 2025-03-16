<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('weather_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('city');
            $table->float('temperature');
            $table->float('humidity')->nullable();
            $table->float('cloud_coverage'); // ✅ Updated from cloud_cover
            $table->float('wind_speed')->nullable();
            $table->float('solar_radiation'); // ✅ Updated from solar_irradiance
            $table->float('sunshine_duration')->nullable();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('weather_data');
    }
};
