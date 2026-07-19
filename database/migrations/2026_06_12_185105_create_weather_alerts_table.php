<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('weather_alerts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('trail_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->enum('alert_type', [
            'Heavy Rain',
            'Strong Wind',
            'Thunderstorm',
            'Extreme Heat',
            'Low Visibility'
        ]);

        $table->text('message');

        $table->enum('severity', [
            'Low',
            'Medium',
            'High'
        ]);

        $table->timestamp('triggered_at');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weather_alerts');
    }
};
