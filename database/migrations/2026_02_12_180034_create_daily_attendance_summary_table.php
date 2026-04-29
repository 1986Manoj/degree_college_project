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
            Schema::create('daily_attendance_summary', function (Blueprint $table) {
            $table->id();
            $table->integer('staff_id')->index();
            $table->string('staff_name');
            $table->date('attendance_date')->index();
            $table->time('first_in')->nullable();
            $table->time('last_out')->nullable();

            // Aapki exact status list
            $table->enum('status', [
                'PRESENT',      // Full day presence
                'HALF_DAY',     // Worked half of the required hours
                'ABSENT',       // No attendance recorded
                'LATE',         // Came after the allowed threshold (but not half day)
                'SHORT_LEAVE',  // Allowed for 1-2 hours personal work
                'OFFICIAL_DUTY',// School ke kaam se bahar (Field trip/Seminar)
                'HOLIDAY',      // Public or School holiday
                'SUNDAY',        // Sunday or Saturday off
                'LEAVE'        // Sunday or Saturday off
            ])->default('ABSENT');
            $table->string('leave_id')->nullable();
            $table->string('add_by')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();

            $table->unique(['staff_id', 'attendance_date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('daily_attendance_summary');
    }
};
