<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('emp_id')->unique();
            $table->string('emp_name')->nullable();
            $table->string('emp_gender')->nullable();
            $table->date('emp_date_of_birth')->nullable();
            $table->string('emp_religion')->nullable();
            $table->string('emp_present_address')->nullable();
            $table->string('emp_permanent_address')->nullable();
            $table->string('emp_qualification')->nullable();
            $table->string('emp_joining_date')->nullable();
            $table->string('emp_starting_salary')->nullable();
            $table->string('emp_phone')->nullable();
            $table->string('emp_address')->nullable();
            $table->string('emp_short_bio')->nullable();
            $table->unsignedBigInteger('emp_designation_id')->nullable();
            $table->foreign('emp_designation_id')->references('id')->on('designations')->onDelete('set null');
            $table->unsignedBigInteger('emp_department_id')->nullable();
            $table->foreign('emp_department_id')->references('id')->on('departments')->onDelete('set null');
            $table->string('emp_type')->nullable(); //Teacher , Employee
            $table->string('emp_job_type')->nullable(); //Full-time , Part-time
            $table->unsignedBigInteger('emp_user_id')->nullable();
            $table->foreign('emp_user_id')->references('id')->on('users')->onDelete('set null');
            $table->string('emp_image')->nullable();
            $table->string('emp_document')->nullable();
            $table->string('emp_status')->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
