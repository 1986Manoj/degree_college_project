<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimetableTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timetable', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedInteger('period'); // Period number
            $table->string('day'); // E.g., "Monday", "Tuesday"
            $table->string('class')->nullable(); // Class name, e.g., "KG", "ONE", etc.
            $table->string('section')->nullable(); // Section, e.g., "A", "B", "C"
            $table->string('subject')->nullable(); // Subject name
            $table->string('staff_id')->nullable(); // Reference to the teacher's ID
            $table->time('start_time')->nullable(); // Start time of the period
            $table->time('end_time')->nullable(); // End time of the period
            $table->unsignedBigInteger('add_by'); // ID of the user who added this record
            $table->timestamps(); // Automatically adds created_at and updated_at columns

            // Foreign key constraint for the user who added the record (assuming a users table)
            $table->foreign('add_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('timetable');
    }
}
