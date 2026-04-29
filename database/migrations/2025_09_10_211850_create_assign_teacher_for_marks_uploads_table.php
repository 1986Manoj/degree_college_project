<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assign_teacher_for_marks_uploads', function (Blueprint $table) {
            $table->id();

            $table->string('class');
            $table->string('section');
            $table->string('medium')->nullable();
            $table->string('stream')->nullable();
            $table->string('side')->nullable();

            $table->unsignedBigInteger('exam_id');
            $table->string('exam_name');

            $table->unsignedBigInteger('subject_id');
            $table->string('subject_name');

            $table->unsignedBigInteger('teacher_id');
            $table->string('teacher_name');

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
            $table->softDeletes(); // enables soft delete
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assign_teacher_for_marks_uploads');
    }
};

