<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screening_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_record_id')->unique()->constrained()->cascadeOnDelete(); // Produces 1..1 to 0..1
            $table->date('screening_date');
            $table->unsignedTinyInteger('age_months');   // age when screened (the advice depends on it)
            $table->unsignedTinyInteger('total_score');
            $table->enum('risk_level', ['Low', 'Medium', 'High']);
            $table->text('recommendation');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screening_results');
    }
};
