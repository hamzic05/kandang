
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('chicken_id')
                ->nullable()
                ->constrained('chickens')
                ->restrictOnDelete();

            $table->foreignId('zone_id')
                ->nullable()
                ->constrained('house_zones')
                ->restrictOnDelete();

            $table->foreignId('health_record_id')
                ->nullable()
                ->constrained('chicken_health_records')
                ->nullOnDelete();

            $table->dateTime('administered_at');

            $table->string('treatment_type', 30);

            $table->unsignedInteger('target_population')
                ->nullable();

            $table->string('administration_route', 50);

            $table->text('reason')->nullable();

            $table->string('administered_by', 100)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('administered_at');
            $table->index('treatment_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_records');
    }
};
