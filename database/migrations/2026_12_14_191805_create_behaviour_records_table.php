<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('behaviour_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->string('mood', 30)->nullable();
            $table->string('behaviour_category', 30);   // Social Interaction, Communication, Repetitive, Sensory, Emotional, Motor
            $table->string('severity', 10)->default('Mild'); // Mild, Moderate, Severe, Positive
            $table->date('observation_date');
            $table->time('observation_time')->nullable();
            $table->string('duration', 30)->nullable();
            $table->string('observer', 100)->nullable();
            $table->text('what_happened_before')->nullable();   // the trigger
            $table->text('what_happened_after')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('behaviour_records');
    }
};
