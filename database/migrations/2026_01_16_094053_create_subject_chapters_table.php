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
  public function up()
{
    Schema::create('subject_chapters', function (Blueprint $table) {
        $table->id();
        // Foreign Key linking to the new table name
        $table->foreignId('course_detail_id')
              ->constrained('class_subject_course_details')
              ->onDelete('cascade');

        $table->integer('chapter_no');
        $table->string('chapter_name');

        $table->string('created_by')->nullable();
        $table->string('updated_by')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subject_chapters');
    }
};
