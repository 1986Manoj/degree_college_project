<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffSchoolTimingSettingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_school_timing_setting', function (Blueprint $table) {
            $table->id();
            $table->string('session');
            $table->string('season');
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('relief_time');
            $table->unsignedBigInteger('add_by');
            $table->timestamps();
            // Foreign key constraint for the 'add_by' column
            $table->foreign('add_by')->references('id')->on('users'); // Assuming 'users' is your user table name
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('staff_school_timing_setting');
    }
}
