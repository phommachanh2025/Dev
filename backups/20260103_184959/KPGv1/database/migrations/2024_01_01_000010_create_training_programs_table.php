<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('trainer_name')->nullable();
            $table->enum('training_type', ['internal', 'external', 'online', 'certification'])->default('internal');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('location')->nullable();
            $table->integer('max_participants')->nullable();
            $table->decimal('cost', 12, 2)->default(0.00);
            $table->enum('status', ['planned', 'ongoing', 'completed', 'cancelled'])->default('planned');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_programs');
    }
};