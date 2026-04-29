<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamMarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_marks', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('roll_no', 100);
            $table->string('exam_id', 100);
            $table->string('exam_slug', 100);
            $table->string('subject_slug', 100);
            $table->string('subject_name', 100);
            $table->integer('theory_max_marks');
            $table->integer('theory_obtain_marks');
            $table->integer('practical_max_marks')->nullable(); // Practical marks can be optional
            $table->integer('practical_obtain_marks')->nullable(); // Practical marks can be optional
            $table->string('created_by', 100);
            $table->string('updated_by', 100)->nullable(); // Could be null if no updates have been made yet
            $table->string('session', 100);
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exam_marks');
    }
}
