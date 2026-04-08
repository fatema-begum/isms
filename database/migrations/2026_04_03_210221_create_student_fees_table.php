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
        Schema::create('student_fees', function (Blueprint $table) {
            $table->id();
            $table->integer('academic_session_id');
            $table->integer('class_id');
            $table->integer('section_id')->nullable();
            $table->integer('student_id');
            $table->integer('fee_category_id');
            $table->string('month')->nullable(); // For monthly subscription fees
            $table->double('fee_amount');
            $table->double('discount_amount')->default(0);
            $table->double('scholarship_amount')->default(0);
            $table->double('total_amount'); // fee_amount - discount - scholarship
            $table->double('paid_amount')->default(0);
            $table->double('due_amount');
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_fees');
    }
};
