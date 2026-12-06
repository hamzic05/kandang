
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chicken_health_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('chicken_id')
                ->constrained('chickens')
                ->restrictOnDelete();

            $table->dateTime('examined_at');

            $table->string('health_status', 30);

            $table->text('symptoms')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('recommendation')->nullable();

            $table->date('next_checkup')->nullable();

            $table->string('examined_by', 100)->nullable();

            $table->timestamps();

            $table->index(['chicken_id', 'examined_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chicken_health_records');
    }
};
