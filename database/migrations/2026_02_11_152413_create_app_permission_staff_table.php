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
    Schema::create('app_permission_staff', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('staff_id')->unique();
        $table->unsignedBigInteger('app_permission_id'); // Menu ID
        $table->string('add_by'); // Employee Unique ID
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
        Schema::dropIfExists('app_permission_staff');
    }
};
