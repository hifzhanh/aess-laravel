<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('child_id')->nullable()->constrained()->nullOnDelete();
            $table->string('notification_type', 30);
            $table->string('notification_title', 120);
            $table->string('notification_message', 500);
            $table->string('update_comment', 500)->nullable();
            $table->enum('status', ['unread', 'read'])->default('unread');
            $table->timestamp('time_sent')->useCurrent();
            $table->timestamps(); // updated_at = the ERD's updatedAt
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
