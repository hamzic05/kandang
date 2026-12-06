
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treatment_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('treatment_record_id')
                ->constrained('treatment_records')
                ->restrictOnDelete();

            $table->foreignId('medicine_id')
                ->constrained('medicines')
                ->restrictOnDelete();

            $table->decimal('quantity', 10, 3);

            $table->string('unit', 20);

            $table->text('dosage_instruction')->nullable();

            $table->string('batch_number', 100)->nullable();

            $table->date('withdrawal_until')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('medicine_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatment_items');
    }
};
