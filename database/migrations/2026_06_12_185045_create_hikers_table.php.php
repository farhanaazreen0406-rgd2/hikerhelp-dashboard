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
    Schema::create('hikers', function (Blueprint $table) {
        $table->id();

        $table->string('telegram_id')->unique();

        $table->string('name');

        $table->string('phone_number');

        $table->enum('experience_level', [
            'Beginner',
            'Intermediate',
            'Advanced'
        ]);

        $table->string('target_mountain')->nullable();

        $table->string('emergency_contact_name');

        $table->string('emergency_contact_phone');

        $table->enum('status', [
            'Active',
            'Inactive'
        ])->default('Active');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hikers');
    }
};
