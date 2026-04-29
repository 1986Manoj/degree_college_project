<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('school_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('session');
            $table->string('title');
            $table->string('holiday_for'); // ALL, STUDENTS, TEACHERS
            $table->json('class_slugs')->nullable(); // Multiple classes save karne ke liye
            $table->date('start_date');
            $table->date('end_date');
            $table->text('description')->nullable();
            $table->string('add_by');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('school_calendars');
    }
};
