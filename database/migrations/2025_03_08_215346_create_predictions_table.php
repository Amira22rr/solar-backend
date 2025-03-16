<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->float('predicted_efficiency');
            $table->string('recommendation'); // e.g., "Adjust panel by 10 degrees"
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('predictions');
    }
};
