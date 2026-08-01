<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            // Personal Information
            $table->string('emp_name');
            $table->string('emp_code')->unique();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('mobile');
            $table->string('email')->unique();
            $table->string('blood')->nullable();
            $table->string('marital')->nullable();
            // Employment Information
            $table->string('department');
            $table->string('designation');
            $table->string('employment_type');
            $table->date('joining_date');
            $table->string('manager')->nullable();
            $table->string('location')->nullable();
            $table->string('shift')->nullable();
            // Address
            $table->text('address1')->nullable();
            $table->text('address2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('pin')->nullable();
            // Skills
            $table->text('skills')->nullable();
            // Status
            $table->string('status')->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('employees');
    }
};
