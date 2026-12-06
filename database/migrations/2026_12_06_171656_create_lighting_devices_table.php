<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lighting_devices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('zone_id')
                ->constrained('house_zones')
                ->restrictOnDelete();

            $table->string('device_code', 50)->unique();
            $table->string('name', 100);
            $table->string('mqtt_topic', 150)->unique();

            $table->boolean('is_active')->default(true);
            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();

            $table->index('zone_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lighting_devices');
    }
};