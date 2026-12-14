<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_answers', function (Blueprint $table) {
            $table->foreignId('screening_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->enum('answer', ['Yes', 'No']);
            $table->primary(['screening_record_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_answers');
    }
};
