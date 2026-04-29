<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamSubjectSettingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exam_subject_setting', function (Blueprint $table) {
            $table->id();  // id - primary key
            $table->unsignedBigInteger('exam_id');  // exam_id - foreign key
            $table->unsignedBigInteger('subject_id');  // subject_id - foreign key
            $table->integer('practical_max_marks')->default(0);  // practical_max_marks - integer
            $table->integer('theory_max_marks')->default(0);  // theory_max_marks - integer
            $table->enum('practical_exam_status', ['ACTIVE', 'INACTIVE']);  // practical_exam_status enum
            $table->time('start_time');  // start_time - store time
            $table->time('end_time');  // end_time - store time
            $table->date('exam_date');  // exam_date - date field
            $table->integer('subject_sequance');  // subject_sequance - integer field
            $table->unsignedBigInteger('created_by');  // created_by - to track who created the record
            $table->softDeletes();  // soft delete column

            $table->timestamps();  // Laravel managed created_at and updated_at

            // Add foreign keys
            $table->foreign('exam_id')->references('id')->on('exams')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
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
        Schema::dropIfExists('exam_subject_setting');
    }
}
