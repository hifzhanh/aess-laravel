<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            // Appointment reminders a parent sets for a child
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->string('type', 40);
            $table->date('remind_date');
            $table->time('remind_time');
            $table->unsignedSmallInteger('alert_before');   // minutes
            $table->unsignedTinyInteger('repeat_count');
            $table->unsignedTinyInteger('repeat_every');    // minutes
            $table->boolean('done')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
