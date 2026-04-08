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
        Schema::create('class_routines', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->string('class_id');
            $table->string('section_id');
            $table->string('subject_id');
            $table->string('teacher_id');
            $table->string('class_day');
            $table->time('class_start_time');
            $table->time('class_end_time');
            $table->integer('period_no');
            $table->string('room_no');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_routines');
    }
};
