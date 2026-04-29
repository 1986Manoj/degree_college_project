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
        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('staff_id');
            $table->string('class_slug');
            $table->string('section')->default('ALL');
            $table->string('stream')->default('ALL');
            $table->string('side')->default('ALL');
            $table->string('medium')->default('ALL');
            $table->string('subject_slug');
            $table->string('subject_part')->default('THEORY');

            // Topics taught in the class
            $table->text('topics_taught_today');

            // Optional YouTube video link for reference
            $table->string('youtube_link')->nullable();

            // Last date for submission
            $table->date('submission_date');

            // Academic Session (e.g., "2025-2026")
            $table->string('session')->nullable();

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('homeworks');
    }
};
