<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id(); // This will create an auto-incrementing primary key column named 'id'
            $table->enum('exam_type', ['UNIT_TEST_EXAM', 'MID_TERM_EXAM', 'FINAL_EXAM', 'PRE_BOARD_EXAM']);
            $table->string('exam_name');
            $table->string('exam_slug');
            $table->enum('status', ['ACTIVE', 'INACTIVE']);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('for_classes');
            $table->string('board');
            $table->string('theory_exam_name');
            $table->string('practical_exam_name');
            $table->timestamps(); // This will create created_at and updated_at columns
            $table->softDeletes(); // This adds the deleted_at column for soft deletes
            $table->unsignedBigInteger('created_by');  // created_by - to track who created the record
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade'); // Assuming users table for created_by
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('exams');
    }
}
