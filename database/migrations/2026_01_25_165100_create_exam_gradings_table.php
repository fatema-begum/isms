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
        Schema::create('exam_gradings', function (Blueprint $table) {
            $table->id();
            $table->string('grade_name')->nullable();
            $table->string('grade_point')->nullable();
            $table->string('mark_form')->nullable();
            $table->string('mark_upto')->nullable();
            $table->string('result_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_gradings');
    }
};
