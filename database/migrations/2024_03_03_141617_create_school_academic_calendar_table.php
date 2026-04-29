<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolAcademicCalendarTable extends Migration
{
    public function up()
    {
        Schema::create('school_academic_calendar', function (Blueprint $table) {
            $table->id();
            $table->string('session');
            $table->string('season');
            $table->string('title');
            $table->string('pic')->nullable();
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('total_days');
            $table->string('holiday');
            $table->string('valid_for');
            $table->json('school_class_ids')->nullable();
            $table->string('holiday_type')->nullable();
            $table->string('event_type')->nullable();
            $table->unsignedBigInteger('add_by');
            $table->foreign('add_by')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes(); // Add this line for soft deletes
        });
    }

    public function down()
    {
        Schema::dropIfExists('school_academic_calendar');
    }
}
