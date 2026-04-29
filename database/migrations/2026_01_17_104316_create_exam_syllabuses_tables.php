<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        // 1. Main Table
        Schema::create('exam_syllabuses', function (Blueprint $table) {
            $table->id();
            $table->string('staff_id');
            $table->string('exam_slug');
            $table->string('class_slug');
            $table->string('section')->default('ALL');
            $table->string('stream')->default('ALL');
            $table->string('side')->default('ALL');
            $table->string('medium')->default('ALL');
            $table->string('subject_slug');
            $table->string('subject_part')->default('THEORY');
            $table->timestamps();
        });

        // 2. Pivot Table (Fixing the Foreign Key Error)
        Schema::create('exam_syllabus_chapters', function (Blueprint $table) {
            $table->id();
            // Yahan humne constrained() mein table ka sahi naam 'exam_syllabuses' diya hai
            $table->foreignId('exam_syllabus_id')
                  ->constrained('exam_syllabuses')
                  ->onDelete('cascade');

            $table->unsignedBigInteger('chapter_id');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('exam_syllabus_chapters');
        Schema::dropIfExists('exam_syllabuses');
    }
};
