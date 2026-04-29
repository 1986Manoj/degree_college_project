<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectCoursesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subject_courses', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('session', 50);
            $table->string('class', 50);
            $table->string('subject', 50);
            $table->string('book_name', 100);
            $table->integer('chapter_no');
            $table->string('chapter', 100);
            $table->date('target_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->enum('copy_check_status', ['PENDING', 'IN_PROGRESS', 'COMPLETED'])->default('PENDING');
            $table->string('activity', 500)->nullable();
            $table->string('principal_remark', 500)->nullable();
            $table->string('exam_syllabus', 500)->nullable();
            $table->string('teacher_remark', 500)->nullable();
            $table->string('created_by', 100);
            $table->string('updated_by', 100)->nullable();
            // Add timestamps and soft delete support
            $table->timestamps(); // Adds 'created_at' and 'updated_at'
            $table->softDeletes(); // Adds the 'deleted_at' column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subject_courses');
    }
}
