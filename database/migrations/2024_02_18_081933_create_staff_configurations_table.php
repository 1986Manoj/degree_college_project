<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffConfigurationsTable extends Migration
{
    public function up()
    {
        Schema::create('staff_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('department');
            $table->string('description')->nullable();
            $table->enum('active_status', ['YES', 'NO'])->default('YES');
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('staff_configurations');
    }
}
