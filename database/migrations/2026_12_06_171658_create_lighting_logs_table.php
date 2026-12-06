<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lighting_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lighting_device_id')
                ->constrained('lighting_devices')
                ->restrictOnDelete();

            $table->foreignId('lighting_schedule_id')
                ->nullable()
                ->constrained('lighting_schedules')
                ->nullOnDelete();

            $table->enum('action', ['on', 'off']);

            $table->enum('status', [
                'pending',
                'sent',
                'success',
                'failed'
            ])->default('pending');

            $table->timestamp('executed_at')->nullable();

            $table->text('message')->nullable();

            $table->timestamps();

            $table->index([
                'lighting_device_id',
                'executed_at'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lighting_logs');
    }
};