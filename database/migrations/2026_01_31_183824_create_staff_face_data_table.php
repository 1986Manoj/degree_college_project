<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('staff_face_data', function (Blueprint $table) {
            $table->id();
            $table->string('staff_id')->unique(); // Employee Unique ID
            $table->string('name');
            $table->json('face_embedding'); // 5 photos ka average array yahan save hoga
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('staff_face_data');
    }
};
