<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bppoku_registrations', function (Blueprint $table) {
            // The BPPOKU form a parent fills in when registering a child (saved in AESS only)
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->string('parent_name', 100);
            $table->string('ic_number', 14);
            $table->string('relationship', 20);
            $table->string('phone', 20);
            $table->string('email', 150);
            $table->string('state', 30);
            $table->string('oku_category', 40);
            $table->string('documents')->default('');   // documents the parent has ready, comma separated
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bppoku_registrations');
    }
};
