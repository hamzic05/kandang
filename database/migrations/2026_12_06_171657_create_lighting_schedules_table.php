<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lighting_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lighting_device_id')
                ->constrained('lighting_devices')
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->time('start_time');
            $table->time('end_time');

            // Contoh: ["monday", "tuesday", "wednesday"]
            $table->json('days_of_week');

            $table->boolean('is_enabled')->default(true);

            $table->timestamps();

            $table->index([
                'lighting_device_id',
                'is_enabled'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lighting_schedules');
    }
};