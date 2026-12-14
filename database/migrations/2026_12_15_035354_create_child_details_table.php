<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_details', function (Blueprint $table) {
            // Guardian contact on file for one child (old child_details table)
            $table->foreignId('child_id')->primary()->constrained()->cascadeOnDelete();
            $table->string('guardian_name', 100);
            $table->string('phone', 20);
            $table->string('address');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_details');
    }
};
