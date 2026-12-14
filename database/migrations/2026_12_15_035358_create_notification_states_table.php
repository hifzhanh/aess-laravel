<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_states', function (Blueprint $table) {
            // Which notices a parent has read or deleted. nkey = md5 of the notice's title and message.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->char('nkey', 32);
            $table->string('state', 10);   // read or deleted
            $table->primary(['user_id', 'nkey']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_states');
    }
};
