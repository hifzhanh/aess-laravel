<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('question_number')->unique();
            $table->string('question_text');
            $table->string('domain', 20)->nullable();   // Social, Communication, Imitation, Sensory
            $table->enum('risk_answer', ['Yes', 'No']); // the answer that counts towards the score
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
