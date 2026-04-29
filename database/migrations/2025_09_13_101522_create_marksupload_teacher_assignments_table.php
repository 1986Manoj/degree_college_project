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
        Schema::create('marks_upload_teacher_assignments', function (Blueprint $table) {
            $table->id();

            // Teacher & Subject (varchar so no cascade constraints)
            $table->string('teacher_id'); // staff_id from teachers table
            $table->string('subject_id'); // subject_slug from subjects table

            // Assignment fields
            $table->string('class_id');    // class_slug
            $table->string('section_id');  // section value
            $table->string('medium');      // medium value
            $table->string('stream')->nullable(); // Science/Commerce/Arts
            $table->string('side')->nullable();   // Bio/Math/others
            $table->string('exam_id')->nullable(); // exam_slug

            // Status
            $table->enum('status', ['Active', 'Inactive'])->default('Active');

            $table->timestamps();

            // 🔹 No foreign key constraints (no cascade)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_teacher_assignments');
    }
};
