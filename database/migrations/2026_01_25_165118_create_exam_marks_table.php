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
        Schema::create('exam_marks', function (Blueprint $table) {
            $table->id();
            $table->string('promotion_std_relation_id')->nullable();
            $table->string('subject_id')->nullable();
            $table->string('student_id')->nullable();
            $table->string('exam_id')->nullable();
            $table->string('marks_distribution_id')->nullable();
            $table->string('marks_obtained')->nullable();
            $table->string('total_marks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_marks');
    }
};
