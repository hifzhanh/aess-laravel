<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();   // Parent Registers Child
            $table->foreignId('ngo_id')->nullable()->constrained('users')->nullOnDelete(); // NGO Admin Manages Child
            $table->string('name', 100);
            $table->string('mykid_no', 14)->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->enum('profile_status', ['Pending', 'Active', 'Inactive'])->default('Pending');
            $table->string('bppoku_ref_no', 30)->nullable();
            $table->enum('bppoku_status', ['Not Submitted', 'Submitted', 'Under Review', 'Approved', 'Rejected'])->default('Not Submitted');
            $table->timestamps(); // created_at = the ERD's regDate
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
