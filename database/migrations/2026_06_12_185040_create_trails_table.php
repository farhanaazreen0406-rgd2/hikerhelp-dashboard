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
    Schema::create('trails', function (Blueprint $table) {
        $table->id();

        $table->string('name');

        $table->string('district');

        $table->enum('difficulty', [
            'Easy',
            'Moderate',
            'Extreme'
        ]);

        $table->decimal('length_km', 5, 2);

        $table->integer('elevation_gain');

        $table->text('risk_factors')->nullable();

        $table->decimal('latitude', 10, 7);

        $table->decimal('longitude', 10, 7);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trails');
    }
};
