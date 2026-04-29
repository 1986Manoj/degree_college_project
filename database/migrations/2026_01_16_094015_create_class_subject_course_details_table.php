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
    public function up(): void
    {
        Schema::create('class_subject_course_details', function (Blueprint $table) {
            $table->id();

            $table->string('staff_id');
            $table->string('class_slug');
            $table->string('section');
            $table->string('stream')->nullable();
            $table->string('side')->nullable();
            $table->string('medium');
            $table->string('subject_slug');
            $table->string('subject_part')->nullable();
            $table->string('book_name')->nullable();
            $table->string('subject_alias')->nullable();

            // Auditing fields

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
        Schema::dropIfExists('class_subject_course_details');
    }
};
