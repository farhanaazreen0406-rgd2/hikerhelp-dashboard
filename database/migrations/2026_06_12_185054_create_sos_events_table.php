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
    Schema::create('sos_events', function (Blueprint $table) {
        $table->id();

        $table->string('hiker_name');

        $table->foreignId('trail_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->decimal('latitude', 10, 7);

        $table->decimal('longitude', 10, 7);

        $table->enum('status', [
            'active',
            'resolved'
        ])->default('active');

        $table->timestamp('triggered_at');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sos_events');
    }
};
