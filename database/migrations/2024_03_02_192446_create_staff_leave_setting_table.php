<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffLeaveSettingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff_leave_setting', function (Blueprint $table) {
            $table->id();
            $table->string('session');
            $table->integer('allowed_full_day_per_month_leave');
            $table->integer('allowed_half_day_per_month_leave');
            $table->integer('allowed_considerable_leave');
            $table->unsignedBigInteger('add_by');
            $table->timestamps();

            // Define foreign key relationship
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
        Schema::dropIfExists('staff_leave_setting');
    }
}