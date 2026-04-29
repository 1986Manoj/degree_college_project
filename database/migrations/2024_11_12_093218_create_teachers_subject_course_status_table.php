<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeachersSubjectCourseStatusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teachers_subject_course_status', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('staff_id'); // Staff ID
            $table->string('staff_name', 100); // Staff name
            $table->string('class', 100); // Class
            $table->string('section', 10); // Section
            $table->string('subject', 100); // Subject
            $table->string('unit_or_chapter_no', 100); // Unit or chapter number
            $table->string('chapter_name', 100); // Chapter name
            $table->string('no_of_chapter_or_unit', 100); // Number of chapters or units
            $table->string('description', 500); // Description
            $table->date('created_at')->nullable(); // Created at
            $table->date('updated_at')->nullable(); // Updated at
            $table->string('created_by', 100); // Created by

            // Optional: Add foreign key constraints if needed
            // $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('teachers_subject_course_status');
    }
}
