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
    Schema::create('hiking_sessions', function (Blueprint $table) {
        $table->id();

       $table->foreignId('hiker_id')
      ->constrained()
      ->cascadeOnDelete();

        $table->foreignId('trail_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->timestamp('start_time');

        $table->timestamp('end_time')->nullable();

        $table->decimal('distance_km', 5, 2)->nullable();

        $table->enum('status', [
            'active',
            'completed',
            'abandoned'
        ])->default('active');

        $table->boolean('sos_triggered')
              ->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hiking_sessions');
    }
};
